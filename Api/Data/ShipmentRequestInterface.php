<?php
/**
 * Eighteentech_OrderIntegration — Shipment creation request contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

/**
 * Payload for {@see \Eighteentech\OrderIntegration\Api\ShipmentManagementInterface::createShipment()}.
 */
interface ShipmentRequestInterface extends OrderIdentityInterface
{
    public const EXTERNAL_SHIPMENT_ID = 'external_shipment_id';
    public const ITEMS                = 'items';
    public const TRACKS               = 'tracks';
    public const COMMENT              = 'comment';
    public const NOTIFY_CUSTOMER      = 'notify_customer';

    /**
     * Optional external shipment id used for idempotency.
     *
     * @return string|null
     */
    public function getExternalShipmentId(): ?string;

    /**
     * @param string|null $externalShipmentId
     * @return $this
     */
    public function setExternalShipmentId(?string $externalShipmentId): self;

    /**
     * Items to ship. Empty array = ship everything still shippable.
     *
     * @return \Eighteentech\OrderIntegration\Api\Data\ShipmentItemRequestInterface[]
     */
    public function getItems(): array;

    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\ShipmentItemRequestInterface[] $items
     * @return $this
     */
    public function setItems(array $items): self;

    /**
     * Tracking numbers to attach to the shipment.
     *
     * @return \Eighteentech\OrderIntegration\Api\Data\TrackDataInterface[]
     */
    public function getTracks(): array;

    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\TrackDataInterface[] $tracks
     * @return $this
     */
    public function setTracks(array $tracks): self;

    /**
     * @return string|null
     */
    public function getComment(): ?string;

    /**
     * @param string|null $comment
     * @return $this
     */
    public function setComment(?string $comment): self;

    /**
     * @return bool
     */
    public function getNotifyCustomer(): bool;

    /**
     * @param bool $notifyCustomer
     * @return $this
     */
    public function setNotifyCustomer(bool $notifyCustomer): self;
}
