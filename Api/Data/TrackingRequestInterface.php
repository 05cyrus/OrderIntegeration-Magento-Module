<?php
/**
 * Eighteentech_OrderIntegration — Tracking update request contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

/**
 * Payload for {@see \Eighteentech\OrderIntegration\Api\TrackingManagementInterface::updateTracking()}.
 *
 * Adds (or updates) tracking on an existing shipment. If no shipment exists yet
 * and the order is shippable, a shipment is created automatically to host the
 * track.
 */
interface TrackingRequestInterface extends OrderIdentityInterface
{
    public const SHIPMENT_INCREMENT_ID = 'shipment_increment_id';
    public const CARRIER_CODE          = 'carrier_code';
    public const TITLE                 = 'title';
    public const TRACK_NUMBER          = 'track_number';
    public const TRACKING_URL          = 'tracking_url';
    public const STATUS                = 'status';
    public const COMMENT               = 'comment';
    public const NOTIFY_CUSTOMER       = 'notify_customer';

    /**
     * Target shipment increment id. Optional — defaults to the latest shipment.
     *
     * @return string|null
     */
    public function getShipmentIncrementId(): ?string;

    /**
     * @param string|null $shipmentIncrementId
     * @return $this
     */
    public function setShipmentIncrementId(?string $shipmentIncrementId): self;

    /**
     * @return string
     */
    public function getCarrierCode(): string;

    /**
     * @param string $carrierCode
     * @return $this
     */
    public function setCarrierCode(string $carrierCode): self;

    /**
     * @return string
     */
    public function getTitle(): string;

    /**
     * @param string $title
     * @return $this
     */
    public function setTitle(string $title): self;

    /**
     * Tracking / AWB number.
     *
     * @return string
     */
    public function getTrackNumber(): string;

    /**
     * @param string $trackNumber
     * @return $this
     */
    public function setTrackNumber(string $trackNumber): self;

    /**
     * @return string|null
     */
    public function getTrackingUrl(): ?string;

    /**
     * @param string|null $trackingUrl
     * @return $this
     */
    public function setTrackingUrl(?string $trackingUrl): self;

    /**
     * Optional lifecycle status to apply alongside the tracking update.
     *
     * @return string|null
     */
    public function getStatus(): ?string;

    /**
     * @param string|null $status
     * @return $this
     */
    public function setStatus(?string $status): self;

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
