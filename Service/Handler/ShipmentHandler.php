<?php
/**
 * Eighteentech_OrderIntegration — Shipment creation handler.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service\Handler;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterfaceFactory;
use Eighteentech\OrderIntegration\Api\Data\ShipmentRequestInterface;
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
use Magento\Sales\Model\Order\Email\Sender\ShipmentSender;
use Magento\Sales\Model\Order\Shipment;
use Magento\Sales\Model\Order\ShipmentFactory;
use Magento\Sales\Model\Order\Shipment\TrackFactory;

/**
 * Creates a shipment (optionally with tracking), preventing duplicate shipments.
 */
class ShipmentHandler implements RequestHandlerInterface
{
    /**
     * @param Config                 $config
     * @param OrderResolver          $orderResolver
     * @param OrderItemMapper        $itemMapper
     * @param ShipmentFactory        $shipmentFactory
     * @param TrackFactory           $trackFactory
     * @param TransactionFactory     $transactionFactory
     * @param ShipmentSender         $shipmentSender
     * @param ResultInterfaceFactory $resultFactory
     * @param Logger                 $logger
     */
    public function __construct(
        private readonly Config $config,
        private readonly OrderResolver $orderResolver,
        private readonly OrderItemMapper $itemMapper,
        private readonly ShipmentFactory $shipmentFactory,
        private readonly TrackFactory $trackFactory,
        private readonly TransactionFactory $transactionFactory,
        private readonly ShipmentSender $shipmentSender,
        private readonly ResultInterfaceFactory $resultFactory,
        private readonly Logger $logger
    ) {
    }

    /**
     * @inheritDoc
     */
    public function handle(object $request, IntegrationLogInterface $log): ResultInterface
    {
        if (!$request instanceof ShipmentRequestInterface) {
            throw new IntegrationException(new Phrase('Invalid shipment payload.'), ErrorCode::INVALID_PAYLOAD);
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

        if (!$order->canShip()) {
            return $this->handleNonShippable($order);
        }

        $qtys = $this->itemMapper->shipmentQtys($order, $request->getItems());
        /** @var Shipment $shipment */
        $shipment = $this->shipmentFactory->create($order, $qtys);
        if (!$shipment->getTotalQty()) {
            throw new IntegrationException(
                new Phrase('There is nothing left to ship on this order.'),
                ErrorCode::CANNOT_SHIP
            );
        }

        $this->attachTracks($shipment, $request);

        if ($request->getComment() !== null && $request->getComment() !== '') {
            $shipment->addComment((string) $request->getComment(), false, false);
        }

        $shipment->register();
        $transaction = $this->transactionFactory->create();
        $transaction->addObject($shipment)->addObject($shipment->getOrder())->save();

        if ($request->getNotifyCustomer()) {
            $this->notify($shipment);
        }

        /** @var ResultInterface $result */
        $result = $this->resultFactory->create();
        return $result->setSuccess(true)
            ->setStatus((string) $shipment->getOrder()->getStatus())
            ->setMessage((string) new Phrase('Shipment %1 created.', [$shipment->getIncrementId()]))
            ->setOrderId((int) $order->getEntityId())
            ->setIncrementId((string) $order->getIncrementId())
            ->setExternalOrderId($order->getExtOrderId() ? (string) $order->getExtOrderId() : null)
            ->setEntityId((int) $shipment->getEntityId())
            ->setEntityIncrementId((string) $shipment->getIncrementId());
    }

    /**
     * @param Order $order
     * @return ResultInterface
     * @throws IntegrationException
     */
    private function handleNonShippable(Order $order): ResultInterface
    {
        if ((int) $order->getShipmentsCollection()->getSize() > 0) {
            $last = $order->getShipmentsCollection()->getLastItem();
            /** @var ResultInterface $result */
            $result = $this->resultFactory->create();
            return $result->setSuccess(true)
                ->setStatus('duplicate')
                ->setMessage((string) new Phrase('Order is already fully shipped; existing shipment returned.'))
                ->setOrderId((int) $order->getEntityId())
                ->setIncrementId((string) $order->getIncrementId())
                ->setEntityId($last->getEntityId() ? (int) $last->getEntityId() : null)
                ->setEntityIncrementId($last->getIncrementId() ? (string) $last->getIncrementId() : null);
        }

        throw new IntegrationException(
            new Phrase('Order "%1" cannot be shipped in its current state.', [$order->getIncrementId()]),
            ErrorCode::CANNOT_SHIP
        );
    }

    /**
     * @param Shipment                 $shipment
     * @param ShipmentRequestInterface $request
     * @return void
     */
    private function attachTracks(Shipment $shipment, ShipmentRequestInterface $request): void
    {
        foreach ($request->getTracks() as $trackData) {
            $number = trim((string) $trackData->getTrackNumber());
            if ($number === '') {
                continue;
            }
            $track = $this->trackFactory->create();
            $track->setTrackNumber($number);
            $track->setCarrierCode($trackData->getCarrierCode() !== '' ? $trackData->getCarrierCode() : 'custom');
            $track->setTitle($trackData->getTitle() !== '' ? $trackData->getTitle() : 'Carrier');
            if ($trackData->getTrackingUrl() !== null && $trackData->getTrackingUrl() !== '') {
                $track->setDescription((string) $trackData->getTrackingUrl());
            }
            $shipment->addTrack($track);
        }
    }

    /**
     * @param Shipment $shipment
     * @return void
     */
    private function notify(Shipment $shipment): void
    {
        try {
            $this->shipmentSender->send($shipment);
        } catch (\Throwable $e) {
            $this->logger->warning('[order_integration] shipment email not sent: ' . $e->getMessage());
        }
    }
}
