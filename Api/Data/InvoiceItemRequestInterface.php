<?php
/**
 * Eighteentech_OrderIntegration — Invoice line item payload contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

/**
 * One SKU/qty pair for a partial invoice. Omit all items for a full invoice.
 */
interface InvoiceItemRequestInterface
{
    public const SKU = 'sku';
    public const QTY = 'qty';

    /**
     * @return string
     */
    public function getSku(): string;

    /**
     * @param string $sku
     * @return $this
     */
    public function setSku(string $sku): self;

    /**
     * @return float
     */
    public function getQty(): float;

    /**
     * @param float $qty
     * @return $this
     */
    public function setQty(float $qty): self;
}
