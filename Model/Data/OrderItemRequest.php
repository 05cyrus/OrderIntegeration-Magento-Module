<?php
/**
 * Eighteentech_OrderIntegration — Order line item payload implementation.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Data;

use Eighteentech\OrderIntegration\Api\Data\OrderItemRequestInterface;

/**
 * @inheritDoc
 */
class OrderItemRequest implements OrderItemRequestInterface
{
    /** @var string */
    private $sku = '';

    /** @var float */
    private $qty = 0.0;

    /** @var float|null */
    private $price;

    /**
     * @inheritDoc
     */
    public function getSku(): string
    {
        return $this->sku;
    }

    /**
     * @inheritDoc
     */
    public function setSku(string $sku): OrderItemRequestInterface
    {
        $this->sku = $sku;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getQty(): float
    {
        return $this->qty;
    }

    /**
     * @inheritDoc
     */
    public function setQty(float $qty): OrderItemRequestInterface
    {
        $this->qty = $qty;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getPrice(): ?float
    {
        return $this->price;
    }

    /**
     * @inheritDoc
     */
    public function setPrice(?float $price): OrderItemRequestInterface
    {
        $this->price = $price;
        return $this;
    }
}
