<?php
/**
 * Eighteentech_OrderIntegration — Invoice line item payload implementation.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Data;

use Eighteentech\OrderIntegration\Api\Data\InvoiceItemRequestInterface;

/**
 * @inheritDoc
 */
class InvoiceItemRequest implements InvoiceItemRequestInterface
{
    /** @var string */
    private $sku = '';

    /** @var float */
    private $qty = 0.0;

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
    public function setSku(string $sku): InvoiceItemRequestInterface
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
    public function setQty(float $qty): InvoiceItemRequestInterface
    {
        $this->qty = $qty;
        return $this;
    }
}
