<?php
/**
 * Eighteentech_OrderIntegration — Order status update request implementation.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Data;

use Eighteentech\OrderIntegration\Api\Data\OrderStatusRequestInterface;

/**
 * @inheritDoc
 */
class OrderStatusRequest implements OrderStatusRequestInterface
{
    /** @var int|null */
    private $orderId;

    /** @var string|null */
    private $incrementId;

    /** @var string|null */
    private $externalOrderId;

    /** @var string */
    private $status = '';

    /** @var string|null */
    private $comment;

    /** @var bool */
    private $notifyCustomer = false;

    /** @var bool */
    private $isVisibleOnFront = false;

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
    public function setOrderId(?int $orderId): OrderStatusRequestInterface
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
    public function setIncrementId(?string $incrementId): OrderStatusRequestInterface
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
    public function setExternalOrderId(?string $externalOrderId): OrderStatusRequestInterface
    {
        $this->externalOrderId = $externalOrderId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * @inheritDoc
     */
    public function setStatus(string $status): OrderStatusRequestInterface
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
    public function setComment(?string $comment): OrderStatusRequestInterface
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
    public function setNotifyCustomer(bool $notifyCustomer): OrderStatusRequestInterface
    {
        $this->notifyCustomer = $notifyCustomer;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getIsVisibleOnFront(): bool
    {
        return $this->isVisibleOnFront;
    }

    /**
     * @inheritDoc
     */
    public function setIsVisibleOnFront(bool $isVisibleOnFront): OrderStatusRequestInterface
    {
        $this->isVisibleOnFront = $isVisibleOnFront;
        return $this;
    }
}
