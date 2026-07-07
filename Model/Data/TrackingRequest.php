<?php
/**
 * Eighteentech_OrderIntegration — Tracking update request implementation.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Data;

use Eighteentech\OrderIntegration\Api\Data\TrackingRequestInterface;

/**
 * @inheritDoc
 */
class TrackingRequest implements TrackingRequestInterface
{
    /** @var int|null */
    private $orderId;

    /** @var string|null */
    private $incrementId;

    /** @var string|null */
    private $externalOrderId;

    /** @var string|null */
    private $shipmentIncrementId;

    /** @var string */
    private $carrierCode = '';

    /** @var string */
    private $title = '';

    /** @var string */
    private $trackNumber = '';

    /** @var string|null */
    private $trackingUrl;

    /** @var string|null */
    private $status;

    /** @var string|null */
    private $comment;

    /** @var bool */
    private $notifyCustomer = false;

    /**
     * @inheritDoc
     */
    public function getOrderId(): ?int
    {
        return $this->orderId;
    }

    /**
     * @inheritDoc
     */
    public function setOrderId(?int $orderId): TrackingRequestInterface
    {
        $this->orderId = $orderId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getIncrementId(): ?string
    {
        return $this->incrementId;
    }

    /**
     * @inheritDoc
     */
    public function setIncrementId(?string $incrementId): TrackingRequestInterface
    {
        $this->incrementId = $incrementId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getExternalOrderId(): ?string
    {
        return $this->externalOrderId;
    }

    /**
     * @inheritDoc
     */
    public function setExternalOrderId(?string $externalOrderId): TrackingRequestInterface
    {
        $this->externalOrderId = $externalOrderId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getShipmentIncrementId(): ?string
    {
        return $this->shipmentIncrementId;
    }

    /**
     * @inheritDoc
     */
    public function setShipmentIncrementId(?string $shipmentIncrementId): TrackingRequestInterface
    {
        $this->shipmentIncrementId = $shipmentIncrementId;
        return $this;
    }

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
    public function setCarrierCode(string $carrierCode): TrackingRequestInterface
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
    public function setTitle(string $title): TrackingRequestInterface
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
    public function setTrackNumber(string $trackNumber): TrackingRequestInterface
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
    public function setTrackingUrl(?string $trackingUrl): TrackingRequestInterface
    {
        $this->trackingUrl = $trackingUrl;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @inheritDoc
     */
    public function setStatus(?string $status): TrackingRequestInterface
    {
        $this->status = $status;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getComment(): ?string
    {
        return $this->comment;
    }

    /**
     * @inheritDoc
     */
    public function setComment(?string $comment): TrackingRequestInterface
    {
        $this->comment = $comment;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getNotifyCustomer(): bool
    {
        return $this->notifyCustomer;
    }

    /**
     * @inheritDoc
     */
    public function setNotifyCustomer(bool $notifyCustomer): TrackingRequestInterface
    {
        $this->notifyCustomer = $notifyCustomer;
        return $this;
    }
}
