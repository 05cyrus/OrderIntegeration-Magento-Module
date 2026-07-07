<?php
/**
 * Eighteentech_OrderIntegration — Order status update handler.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service\Handler;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Eighteentech\OrderIntegration\Api\Data\OrderStatusRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterfaceFactory;
use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Eighteentech\OrderIntegration\Helper\Config;
use Eighteentech\OrderIntegration\Service\OrderResolver;
use Eighteentech\OrderIntegration\Service\RequestHandlerInterface;
use Eighteentech\OrderIntegration\Service\StatusMapper;
use Magento\Framework\Phrase;
use Magento\Sales\Model\Order;

/**
 * Applies a lifecycle status transition to an existing order.
 */
class OrderStatusHandler implements RequestHandlerInterface
{
    /**
     * @param Config                 $config
     * @param OrderResolver          $orderResolver
     * @param StatusMapper           $statusMapper
     * @param ResultInterfaceFactory $resultFactory
     */
    public function __construct(
        private readonly Config $config,
        private readonly OrderResolver $orderResolver,
        private readonly StatusMapper $statusMapper,
        private readonly ResultInterfaceFactory $resultFactory
    ) {
    }

    /**
     * @inheritDoc
     */
    public function handle(object $request, IntegrationLogInterface $log): ResultInterface
    {
        if (!$request instanceof OrderStatusRequestInterface) {
            throw new IntegrationException(new Phrase('Invalid status payload.'), ErrorCode::INVALID_PAYLOAD);
        }
        if (!$this->config->isModuleEnabled()) {
            throw new IntegrationException(
                new Phrase('The order integration module is disabled.'),
                ErrorCode::MODULE_DISABLED
            );
        }

        $status = trim((string) $request->getStatus());
        if ($status === '') {
            throw new IntegrationException(new Phrase('A status value is required.'), ErrorCode::INVALID_STATUS);
        }

        /** @var Order $order */
        $order = $this->orderResolver->resolve($request);
        $this->stampLog($log, $order);

        $applied = $this->statusMapper->apply(
            $order,
            $status,
            $request->getComment(),
            $request->getNotifyCustomer(),
            $request->getIsVisibleOnFront()
        );

        /** @var ResultInterface $result */
        $result = $this->resultFactory->create();
        return $result->setSuccess(true)
            ->setStatus($applied['status'])
            ->setMessage((string) new Phrase('Order status updated to "%1".', [$applied['label']]))
            ->setOrderId((int) $order->getEntityId())
            ->setIncrementId((string) $order->getIncrementId())
            ->setExternalOrderId($order->getExtOrderId() ? (string) $order->getExtOrderId() : null);
    }

    /**
     * @param IntegrationLogInterface $log
     * @param Order                   $order
     * @return void
     */
    private function stampLog(IntegrationLogInterface $log, Order $order): void
    {
        $log->setMagentoOrderId((int) $order->getEntityId());
        $log->setIncrementId((string) $order->getIncrementId());
        if ($order->getExtOrderId()) {
            $log->setExternalOrderId((string) $order->getExtOrderId());
        }
    }
}
