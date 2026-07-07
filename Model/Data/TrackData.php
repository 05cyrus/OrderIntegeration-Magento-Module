<?php
/**
 * Eighteentech_OrderIntegration — Shipment tracking data implementation.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Data;

use Eighteentech\OrderIntegration\Api\Data\TrackDataInterface;

/**
 * @inheritDoc
 */
class TrackData implements TrackDataInterface
{
    /** @var string */
    private $carrierCode = '';

    /** @var string */
    private $title = '';

    /** @var string */
    private $trackNumber = '';

    /** @var string|null */
    private $trackingUrl;

    /**
     * @inheritDoc
     */
    public function getCarrierCode(): string
    {
        return $this->carrierCode;
    }

    /**
     * @inheritDoc
     */
    public function setCarrierCode(string $carrierCode): TrackDataInterface
    {
        $this->carrierCode = $carrierCode;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @inheritDoc
     */
    public function setTitle(string $title): TrackDataInterface
    {
        $this->title = $title;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getTrackNumber(): string
    {
        return $this->trackNumber;
    }

    /**
     * @inheritDoc
     */
    public function setTrackNumber(string $trackNumber): TrackDataInterface
    {
        $this->trackNumber = $trackNumber;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getTrackingUrl(): ?string
    {
        return $this->trackingUrl;
    }

    /**
     * @inheritDoc
     */
    public function setTrackingUrl(?string $trackingUrl): TrackDataInterface
    {
        $this->trackingUrl = $trackingUrl;
        return $this;
    }
}
