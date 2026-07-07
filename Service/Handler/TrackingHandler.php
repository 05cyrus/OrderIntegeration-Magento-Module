<?php
/**
 * Eighteentech_OrderIntegration — Tracking update handler.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service\Handler;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterfaceFactory;
use Eighteentech\OrderIntegration\Api\Data\TrackingRequestInterface;
use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Eighteentech\OrderIntegration\Helper\Config;
use Eighteentech\OrderIntegration\Service\OrderItemMapper;
use Eighteentech\OrderIntegration\Service\OrderResolver;
use Eighteentech\OrderIntegration\Service\RequestHandlerInterface;
use Eighteentech\OrderIntegration\Service\StatusMapper;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\DB\TransactionFactory;
use Magento\Framework\Phrase;
use Magento\Sales\Api\ShipmentRepositoryInterface;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Shipment;
use Magento\Sales\Model\Order\ShipmentFactory;
use Magento\Sales\Model\Order\Shipment\TrackFactory;

/**
 * Adds or updates a shipment tracking number (AWB), creating a shipment to host
 * the track when necessary, and never duplicating an existing track number.
 */
class TrackingHandler implements RequestHandlerInterface
{
    /**
     * @param Config                       $config
     * @param OrderResolver                $orderResolver
     * @param ShipmentRepositoryInterface  $shipmentRepository
     * @param SearchCriteriaBuilder        $searchCriteriaBuilder
     * @param ShipmentFactory              $shipmentFactory
     * @param TrackFactory                 $trackFactory
     * @param TransactionFactory           $transactionFactory
     * @param StatusMapper                 $statusMapper
     * @param OrderItemMapper              $itemMapper
     * @param ResultInterfaceFactory       $resultFactory
     */
    public function __construct(
        private readonly Config $config,
        private readonly OrderResolver $orderResolver,
        private readonly ShipmentRepositoryInterface $shipmentRepository,
        private readonly SearchCriteriaBuilder $searchCriteriaBuilder,
        private readonly ShipmentFactory $shipmentFactory,
        private readonly TrackFactory $trackFactory,
        private readonly TransactionFactory $transactionFactory,
        private readonly StatusMapper $statusMapper,
        private readonly OrderItemMapper $itemMapper,
        private readonly ResultInterfaceFactory $resultFactory
    ) {
    }

    /**
     * @inheritDoc
     */
    public function handle(object $request, IntegrationLogInterface $log): ResultInterface
    {
        if (!$request instanceof TrackingRequestInterface) {
            throw new IntegrationException(new Phrase('Invalid tracking payload.'), ErrorCode::INVALID_PAYLOAD);
        }
        if (!$this->config->isModuleEnabled()) {
            throw new IntegrationException(
                new Phrase('The order integration module is disabled.'),
                ErrorCode::MODULE_DISABLED
            );
        }

        $number = trim((string) $request->getTrackNumber());
        if ($number === '') {
            throw new IntegrationException(
                new Phrase('A tracking number is required.'),
                ErrorCode::INVALID_TRACKING_DATA
            );
        }
        $carrier = $request->getCarrierCode() !== '' ? $request->getCarrierCode() : 'custom';
        $title = $request->getTitle() !== '' ? $request->getTitle() : 'Carrier';
        $url = $request->getTrackingUrl();

        /** @var Order $order */
        $order = $this->orderResolver->resolve($request);
        $log->setMagentoOrderId((int) $order->getEntityId());
        $log->setIncrementId((string) $order->getIncrementId());

        $shipment = $this->resolveShipment($order, $request->getShipmentIncrementId());

        $this->upsertTrack($shipment, $number, $carrier, $title, $url);

        if ($request->getComment() !== null && $request->getComment() !== '') {
            $shipment->addComment((string) $request->getComment(), false, false);
        }

        $transaction = $this->transactionFactory->create();
        $transaction->addObject($shipment)->addObject($shipment->getOrder())->save();

        $appliedStatus = (string) $order->getStatus();
        if ($request->getStatus() !== null && $request->getStatus() !== '') {
            $applied = $this->statusMapper->apply(
                $order,
                (string) $request->getStatus(),
                $request->getComment(),
                $request->getNotifyCustomer(),
                false
            );
            $appliedStatus = $applied['status'];
        }

        /** @var ResultInterface $result */
        $result = $this->resultFactory->create();
        return $result->setSuccess(true)
            ->setStatus($appliedStatus)
            ->setMessage((string) new Phrase('Tracking number "%1" recorded on shipment %2.', [
                $number,
                $shipment->getIncrementId(),
            ]))
            ->setOrderId((int) $order->getEntityId())
            ->setIncrementId((string) $order->getIncrementId())
            ->setExternalOrderId($order->getExtOrderId() ? (string) $order->getExtOrderId() : null)
            ->setEntityId((int) $shipment->getEntityId())
            ->setEntityIncrementId((string) $shipment->getIncrementId());
    }

    /**
     * Find the target shipment, creating one when none exists and the order is
     * shippable.
     *
     * @param Order       $order
     * @param string|null $shipmentIncrementId
     * @return Shipment
     * @throws IntegrationException
     */
    private function resolveShipment(Order $order, ?string $shipmentIncrementId): Shipment
    {
        if ($shipmentIncrementId !== null && $shipmentIncrementId !== '') {
            $criteria = $this->searchCriteriaBuilder
                ->addFilter('increment_id', $shipmentIncrementId)
                ->addFilter('order_id', (int) $order->getEntityId())
                ->setPageSize(1)
                ->create();
            $items = $this->shipmentRepository->getList($criteria)->getItems();
            if ($items) {
                /** @var Shipment $shipment */
                $shipment = reset($items);
                $shipment->setOrder($order);
                return $shipment;
            }
            throw new IntegrationException(
                new Phrase('Shipment "%1" was not found for this order.', [$shipmentIncrementId]),
                ErrorCode::INVALID_TRACKING_DATA
            );
        }

        if ((int) $order->getShipmentsCollection()->getSize() > 0) {
            /** @var Shipment $shipment */
            $shipment = $order->getShipmentsCollection()->getLastItem();
            $shipment->setOrder($order);
            return $shipment;
        }

        if (!$order->canShip()) {
            throw new IntegrationException(
                new Phrase('No shipment exists for order "%1" and it cannot be shipped.', [$order->getIncrementId()]),
                ErrorCode::INVALID_TRACKING_DATA
            );
        }

        // Build the item->qty map explicitly; ShipmentFactory does not auto-populate
        // items from an empty array (it would yield an empty shipment).
        $qtys = $this->itemMapper->shipmentQtys($order, []);
        /** @var Shipment $shipment */
        $shipment = $this->shipmentFactory->create($order, $qtys);
        if (!$shipment->getTotalQty()) {
            throw new IntegrationException(
                new Phrase('There are no shippable items to host the tracking number.'),
                ErrorCode::INVALID_TRACKING_DATA
            );
        }
        $shipment->register();

        return $shipment;
    }

    /**
     * Add the track, or update it in place if the number already exists.
     *
     * @param Shipment    $shipment
     * @param string      $number
     * @param string      $carrier
     * @param string      $title
     * @param string|null $url
     * @return void
     */
    private function upsertTrack(Shipment $shipment, string $number, string $carrier, string $title, ?string $url): void
    {
        foreach ($shipment->getAllTracks() as $existing) {
            if ((string) $existing->getTrackNumber() === $number) {
                $existing->setCarrierCode($carrier);
                $existing->setTitle($title);
                if ($url !== null && $url !== '') {
                    $existing->setDescription($url);
                }
                return;
            }
        }

        $track = $this->trackFactory->create();
        $track->setTrackNumber($number);
        $track->setCarrierCode($carrier);
        $track->setTitle($title);
        if ($url !== null && $url !== '') {
            $track->setDescription($url);
        }
        $shipment->addTrack($track);
    }
}
