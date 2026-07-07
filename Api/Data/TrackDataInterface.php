<?php
/**
 * Eighteentech_OrderIntegration — Shipment tracking data contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

/**
 * A single tracking number attached to a shipment.
 */
interface TrackDataInterface
{
    public const CARRIER_CODE = 'carrier_code';
    public const TITLE        = 'title';
    public const TRACK_NUMBER = 'track_number';
    public const TRACKING_URL = 'tracking_url';

    /**
     * Carrier code, e.g. "custom", "fedex", "ups".
     *
     * @return string
     */
    public function getCarrierCode(): string;

    /**
     * @param string $carrierCode
     * @return $this
     */
    public function setCarrierCode(string $carrierCode): self;

    /**
     * Carrier title shown to the customer.
     *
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
     * Optional tracking URL.
     *
     * @return string|null
     */
    public function getTrackingUrl(): ?string;

    /**
     * @param string|null $trackingUrl
     * @return $this
     */
    public function setTrackingUrl(?string $trackingUrl): self;
}
