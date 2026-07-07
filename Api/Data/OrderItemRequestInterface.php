<?php
/**
 * Eighteentech_OrderIntegration — Order line item payload contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

/**
 * A single product line for the order-creation request.
 */
interface OrderItemRequestInterface
{
    public const SKU   = 'sku';
    public const QTY   = 'qty';
    public const PRICE = 'price';

    /**
     * Product SKU.
     *
     * @return string
     */
    public function getSku(): string;

    /**
     * @param string $sku
     * @return $this
     */
    public function setSku(string $sku): self;

    /**
     * Ordered quantity.
     *
     * @return float
     */
    public function getQty(): float;

    /**
     * @param float $qty
     * @return $this
     */
    public function setQty(float $qty): self;

    /**
     * Optional custom price override. Null = use the catalog price.
     *
     * @return float|null
     */
    public function getPrice(): ?float;

    /**
     * @param float|null $price
     * @return $this
     */
    public function setPrice(?float $price): self;
}
