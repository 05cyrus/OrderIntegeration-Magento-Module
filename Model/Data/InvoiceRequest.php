<?php
/**
 * Eighteentech_OrderIntegration — Invoice creation request implementation.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Data;

use Eighteentech\OrderIntegration\Api\Data\InvoiceRequestInterface;

/**
 * @inheritDoc
 */
class InvoiceRequest implements InvoiceRequestInterface
{
    /** @var int|null */
    private $orderId;

    /** @var string|null */
    private $incrementId;

    /** @var string|null */
    private $externalOrderId;

    /** @var string|null */
    private $externalInvoiceId;

    /** @var \Eighteentech\OrderIntegration\Api\Data\InvoiceItemRequestInterface[] */
    private $items = [];

    /** @var bool */
    private $capture = false;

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
    public function setOrderId(?int $orderId): InvoiceRequestInterface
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
    public function setIncrementId(?string $incrementId): InvoiceRequestInterface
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
    public function setExternalOrderId(?string $externalOrderId): InvoiceRequestInterface
    {
        $this->externalOrderId = $externalOrderId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getExternalInvoiceId(): ?string
    {
        return $this->externalInvoiceId;
    }

    /**
     * @inheritDoc
     */
    public function setExternalInvoiceId(?string $externalInvoiceId): InvoiceRequestInterface
    {
        $this->externalInvoiceId = $externalInvoiceId;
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
    public function setItems(array $items): InvoiceRequestInterface
    {
        $this->items = array_values($items);
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getCapture(): bool
    {
        return $this->capture;
    }

    /**
     * @inheritDoc
     */
    public function setCapture(bool $capture): InvoiceRequestInterface
    {
        $this->capture = $capture;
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
    public function setComment(?string $comment): InvoiceRequestInterface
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
    public function setNotifyCustomer(bool $notifyCustomer): InvoiceRequestInterface
    {
        $this->notifyCustomer = $notifyCustomer;
        return $this;
    }
}
