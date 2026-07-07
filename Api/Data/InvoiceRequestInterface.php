<?php
/**
 * Eighteentech_OrderIntegration — Invoice creation request contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

/**
 * Payload for {@see \Eighteentech\OrderIntegration\Api\InvoiceManagementInterface::createInvoice()}.
 */
interface InvoiceRequestInterface extends OrderIdentityInterface
{
    public const EXTERNAL_INVOICE_ID = 'external_invoice_id';
    public const ITEMS               = 'items';
    public const CAPTURE             = 'capture';
    public const COMMENT             = 'comment';
    public const NOTIFY_CUSTOMER     = 'notify_customer';

    /**
     * Optional external invoice id used for idempotency.
     *
     * @return string|null
     */
    public function getExternalInvoiceId(): ?string;

    /**
     * @param string|null $externalInvoiceId
     * @return $this
     */
    public function setExternalInvoiceId(?string $externalInvoiceId): self;

    /**
     * Items to invoice. Empty array = invoice everything still invoiceable.
     *
     * @return \Eighteentech\OrderIntegration\Api\Data\InvoiceItemRequestInterface[]
     */
    public function getItems(): array;

    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\InvoiceItemRequestInterface[] $items
     * @return $this
     */
    public function setItems(array $items): self;

    /**
     * Whether to attempt an online capture (for capable payment methods).
     *
     * @return bool
     */
    public function getCapture(): bool;

    /**
     * @param bool $capture
     * @return $this
     */
    public function setCapture(bool $capture): self;

    /**
     * @return string|null
     */
    public function getComment(): ?string;

    /**
     * @param string|null $comment
     * @return $this
     */
    public function setComment(?string $comment): self;

    /**
     * @return bool
     */
    public function getNotifyCustomer(): bool;

    /**
     * @param bool $notifyCustomer
     * @return $this
     */
    public function setNotifyCustomer(bool $notifyCustomer): self;
}
