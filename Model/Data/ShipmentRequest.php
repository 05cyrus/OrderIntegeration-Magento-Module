<?php
/**
 * Eighteentech_OrderIntegration — Shipment creation request implementation.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Data;

use Eighteentech\OrderIntegration\Api\Data\ShipmentRequestInterface;

/**
 * @inheritDoc
 */
class ShipmentRequest implements ShipmentRequestInterface
{
    /** @var int|null */
    private $orderId;

    /** @var string|null */
    private $incrementId;

    /** @var string|null */
    private $externalOrderId;

    /** @var string|null */
    private $externalShipmentId;

    /** @var \Eighteentech\OrderIntegration\Api\Data\ShipmentItemRequestInterface[] */
    private $items = [];

    /** @var \Eighteentech\OrderIntegration\Api\Data\TrackDataInterface[] */
    private $tracks = [];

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
    public function setOrderId(?int $orderId): ShipmentRequestInterface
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
    public function setIncrementId(?string $incrementId): ShipmentRequestInterface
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
    public function setExternalOrderId(?string $externalOrderId): ShipmentRequestInterface
    {
        $this->externalOrderId = $externalOrderId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getExternalShipmentId(): ?string
    {
        return $this->externalShipmentId;
    }

    /**
     * @inheritDoc
     */
    public function setExternalShipmentId(?string $externalShipmentId): ShipmentRequestInterface
    {
        $this->externalShipmentId = $externalShipmentId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * @inheritDoc
     */
    public function setItems(array $items): ShipmentRequestInterface
    {
        $this->items = array_values($items);
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getTracks(): array
    {
        return $this->tracks;
    }

    /**
     * @inheritDoc
     */
    public function setTracks(array $tracks): ShipmentRequestInterface
    {
        $this->tracks = array_values($tracks);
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
    public function setComment(?string $comment): ShipmentRequestInterface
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
    public function setNotifyCustomer(bool $notifyCustomer): ShipmentRequestInterface
    {
        $this->notifyCustomer = $notifyCustomer;
        return $this;
    }
}
