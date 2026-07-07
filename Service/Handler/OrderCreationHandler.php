<?php
/**
 * Eighteentech_OrderIntegration — Order creation handler.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service\Handler;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Eighteentech\OrderIntegration\Api\Data\OrderRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterfaceFactory;
use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Eighteentech\OrderIntegration\Helper\Config;
use Eighteentech\OrderIntegration\Logger\Logger;
use Eighteentech\OrderIntegration\Service\CustomerResolver;
use Eighteentech\OrderIntegration\Service\IdempotencyGuard;
use Eighteentech\OrderIntegration\Service\OrderResolver;
use Eighteentech\OrderIntegration\Service\ProductValidator;
use Eighteentech\OrderIntegration\Service\QuoteBuilder;
use Eighteentech\OrderIntegration\Service\RequestHandlerInterface;
use Magento\Framework\Phrase;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Email\Sender\OrderSender;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Orchestrates the full order-creation flow with idempotency and customer mapping.
 */
class OrderCreationHandler implements RequestHandlerInterface
{
    /**
     * @param Config                   $config
     * @param StoreManagerInterface    $storeManager
     * @param IdempotencyGuard         $guard
     * @param OrderResolver            $orderResolver
     * @param CustomerResolver         $customerResolver
     * @param ProductValidator         $productValidator
     * @param QuoteBuilder             $quoteBuilder
     * @param OrderRepositoryInterface $orderRepository
     * @param OrderSender              $orderSender
     * @param ResultInterfaceFactory   $resultFactory
     * @param Logger                   $logger
     */
    public function __construct(
        private readonly Config $config,
        private readonly StoreManagerInterface $storeManager,
        private readonly IdempotencyGuard $guard,
        private readonly OrderResolver $orderResolver,
        private readonly CustomerResolver $customerResolver,
        private readonly ProductValidator $productValidator,
        private readonly QuoteBuilder $quoteBuilder,
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly OrderSender $orderSender,
        private readonly ResultInterfaceFactory $resultFactory,
        private readonly Logger $logger
    ) {
    }

    /**
     * @inheritDoc
     */
    public function handle(object $request, IntegrationLogInterface $log): ResultInterface
    {
        if (!$request instanceof OrderRequestInterface) {
            throw new IntegrationException(new Phrase('Invalid order payload.'), ErrorCode::INVALID_PAYLOAD);
        }
        $this->assertEnabled();

        $externalId = trim((string) $request->getExternalOrderId());
        if ($externalId === '') {
            throw new IntegrationException(
                new Phrase('external_order_id is required.'),
                ErrorCode::INVALID_PAYLOAD
            );
        }
        if ($request->getCustomer() === null) {
            throw new IntegrationException(new Phrase('Customer information is required.'), ErrorCode::INVALID_PAYLOAD);
        }
        if ($request->getBillingAddress() === null) {
            throw new IntegrationException(new Phrase('Billing address is required.'), ErrorCode::INVALID_PAYLOAD);
        }

        $store = $this->resolveStore($request);
        $websiteId = $request->getWebsiteId() ?? (int) $store->getWebsiteId();
        $storeId = (int) $store->getId();
        $log->setExternalOrderId($externalId);

        $this->guard->lock($externalId);
        try {
            $existing = $this->orderResolver->findByExternalId($externalId);
            if ($existing !== null) {
                return $this->duplicateResult($existing, $externalId, $log);
            }

            $customer = $this->customerResolver->resolve(
                $request->getCustomer(),
                $websiteId,
                $storeId,
                $request->getCustomerGroupId()
            );
            $log->setCustomerEmail($customer->getEmail());

            $products = $this->productValidator->validate($request->getItems(), $websiteId, $storeId);

            $orderId = $this->quoteBuilder->buildAndPlace($request, $store, $customer, $products);

            /** @var Order $order */
            $order = $this->orderRepository->get($orderId);
            $order->setExtOrderId($externalId);
            if ($request->getOrderComment() !== null && $request->getOrderComment() !== '') {
                $order->addCommentToStatusHistory((string) $request->getOrderComment());
            }
            $this->orderRepository->save($order);

            if ($request->getSendEmail()) {
                $this->sendConfirmation($order);
            }

            $log->setMagentoOrderId((int) $order->getEntityId());
            $log->setIncrementId((string) $order->getIncrementId());

            /** @var ResultInterface $result */
            $result = $this->resultFactory->create();
            return $result->setSuccess(true)
                ->setStatus((string) $order->getStatus())
                ->setMessage((string) new Phrase('Order created successfully.'))
                ->setOrderId((int) $order->getEntityId())
                ->setIncrementId((string) $order->getIncrementId())
                ->setCustomerId((int) $customer->getId())
                ->setExternalOrderId($externalId);
        } finally {
            $this->guard->unlock($externalId);
        }
    }

    /**
     * @return void
     * @throws IntegrationException
     */
    private function assertEnabled(): void
    {
        if (!$this->config->isModuleEnabled()) {
            throw new IntegrationException(
                new Phrase('The order integration module is disabled.'),
                ErrorCode::MODULE_DISABLED
            );
        }
    }

    /**
     * @param OrderRequestInterface $request
     * @return StoreInterface
     * @throws IntegrationException
     */
    private function resolveStore(OrderRequestInterface $request): StoreInterface
    {
        try {
            if ($request->getStoreId() !== null) {
                return $this->storeManager->getStore($request->getStoreId());
            }
            if ($request->getStoreCode() !== null && $request->getStoreCode() !== '') {
                return $this->storeManager->getStore($request->getStoreCode());
            }
            return $this->storeManager->getStore();
        } catch (\Exception $e) {
            throw new IntegrationException(
                new Phrase('Could not resolve the target store: %1', [$e->getMessage()]),
                ErrorCode::INVALID_PAYLOAD,
                [],
                $e
            );
        }
    }

    /**
     * @param Order  $existing
     * @param string $externalId
     * @param IntegrationLogInterface $log
     * @return ResultInterface
     */
    private function duplicateResult(Order $existing, string $externalId, IntegrationLogInterface $log): ResultInterface
    {
        $log->setMagentoOrderId((int) $existing->getEntityId());
        $log->setIncrementId((string) $existing->getIncrementId());

        /** @var ResultInterface $result */
        $result = $this->resultFactory->create();
        return $result->setSuccess(true)
            ->setStatus('duplicate')
            ->setMessage((string) new Phrase('Order already exists for this external order id; existing order returned.'))
            ->setOrderId((int) $existing->getEntityId())
            ->setIncrementId((string) $existing->getIncrementId())
            ->setCustomerId($existing->getCustomerId() ? (int) $existing->getCustomerId() : null)
            ->setExternalOrderId($externalId);
    }

    /**
     * @param Order $order
     * @return void
     */
    private function sendConfirmation(Order $order): void
    {
        try {
            $this->orderSender->send($order);
        } catch (\Throwable $e) {
            $this->logger->warning('[order_integration] order email not sent: ' . $e->getMessage());
        }
    }
}
