<?php
/**
 * Eighteentech_OrderIntegration — Invoice creation handler.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service\Handler;

use Eighteentech\OrderIntegration\Api\Data\InvoiceRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterfaceFactory;
use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Eighteentech\OrderIntegration\Helper\Config;
use Eighteentech\OrderIntegration\Logger\Logger;
use Eighteentech\OrderIntegration\Service\OrderItemMapper;
use Eighteentech\OrderIntegration\Service\OrderResolver;
use Eighteentech\OrderIntegration\Service\RequestHandlerInterface;
use Magento\Framework\DB\TransactionFactory;
use Magento\Framework\Phrase;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Email\Sender\InvoiceSender;
use Magento\Sales\Model\Order\Invoice;
use Magento\Sales\Model\Service\InvoiceService;

/**
 * Creates an invoice for an order, preventing duplicate invoicing.
 */
class InvoiceHandler implements RequestHandlerInterface
{
    /**
     * @param Config                 $config
     * @param OrderResolver          $orderResolver
     * @param OrderItemMapper        $itemMapper
     * @param InvoiceService         $invoiceService
     * @param TransactionFactory     $transactionFactory
     * @param InvoiceSender          $invoiceSender
     * @param ResultInterfaceFactory $resultFactory
     * @param Logger                 $logger
     */
    public function __construct(
        private readonly Config $config,
        private readonly OrderResolver $orderResolver,
        private readonly OrderItemMapper $itemMapper,
        private readonly InvoiceService $invoiceService,
        private readonly TransactionFactory $transactionFactory,
        private readonly InvoiceSender $invoiceSender,
        private readonly ResultInterfaceFactory $resultFactory,
        private readonly Logger $logger
    ) {
    }

    /**
     * @inheritDoc
     */
    public function handle(object $request, IntegrationLogInterface $log): ResultInterface
    {
        if (!$request instanceof InvoiceRequestInterface) {
            throw new IntegrationException(new Phrase('Invalid invoice payload.'), ErrorCode::INVALID_PAYLOAD);
        }
        if (!$this->config->isModuleEnabled()) {
            throw new IntegrationException(
                new Phrase('The order integration module is disabled.'),
                ErrorCode::MODULE_DISABLED
            );
        }

        /** @var Order $order */
        $order = $this->orderResolver->resolve($request);
        $log->setMagentoOrderId((int) $order->getEntityId());
        $log->setIncrementId((string) $order->getIncrementId());

        if (!$order->canInvoice()) {
            return $this->handleNonInvoiceable($order, $log);
        }

        $qtys = $this->itemMapper->map($order, $request->getItems());
        $invoice = $this->invoiceService->prepareInvoice($order, $qtys);
        if (!$invoice->getTotalQty()) {
            throw new IntegrationException(
                new Phrase('There is nothing left to invoice on this order.'),
                ErrorCode::CANNOT_INVOICE
            );
        }

        $invoice->setRequestedCaptureCase($request->getCapture() ? Invoice::CAPTURE_ONLINE : Invoice::CAPTURE_OFFLINE);
        if ($request->getComment() !== null && $request->getComment() !== '') {
            $invoice->addComment((string) $request->getComment(), false, false);
        }
        $invoice->register();

        $resultOrder = $invoice->getOrder();
        $transaction = $this->transactionFactory->create();
        $transaction->addObject($invoice)->addObject($resultOrder)->save();

        if ($request->getNotifyCustomer()) {
            $this->notify($invoice);
        }

        /** @var ResultInterface $result */
        $result = $this->resultFactory->create();
        return $result->setSuccess(true)
            ->setStatus((string) $resultOrder->getStatus())
            ->setMessage((string) new Phrase('Invoice %1 created.', [$invoice->getIncrementId()]))
            ->setOrderId((int) $order->getEntityId())
            ->setIncrementId((string) $order->getIncrementId())
            ->setExternalOrderId($order->getExtOrderId() ? (string) $order->getExtOrderId() : null)
            ->setEntityId((int) $invoice->getEntityId())
            ->setEntityIncrementId((string) $invoice->getIncrementId());
    }

    /**
     * When the order can no longer be invoiced, treat an already-invoiced order as
     * an idempotent success and anything else as a hard error.
     *
     * @param Order                   $order
     * @param IntegrationLogInterface $log
     * @return ResultInterface
     * @throws IntegrationException
     */
    private function handleNonInvoiceable(Order $order, IntegrationLogInterface $log): ResultInterface
    {
        if ($order->hasInvoices() || (float) $order->getTotalInvoiced() > 0) {
            $last = $order->getInvoiceCollection()->getLastItem();
            /** @var ResultInterface $result */
            $result = $this->resultFactory->create();
            return $result->setSuccess(true)
                ->setStatus('duplicate')
                ->setMessage((string) new Phrase('Order is already invoiced; existing invoice returned.'))
                ->setOrderId((int) $order->getEntityId())
                ->setIncrementId((string) $order->getIncrementId())
                ->setEntityId($last->getEntityId() ? (int) $last->getEntityId() : null)
                ->setEntityIncrementId($last->getIncrementId() ? (string) $last->getIncrementId() : null);
        }

        throw new IntegrationException(
            new Phrase('Order "%1" cannot be invoiced in its current state.', [$order->getIncrementId()]),
            ErrorCode::CANNOT_INVOICE
        );
    }

    /**
     * @param Invoice $invoice
     * @return void
     */
    private function notify(Invoice $invoice): void
    {
        try {
            $this->invoiceSender->send($invoice);
        } catch (\Throwable $e) {
            $this->logger->warning('[order_integration] invoice email not sent: ' . $e->getMessage());
        }
    }
}
