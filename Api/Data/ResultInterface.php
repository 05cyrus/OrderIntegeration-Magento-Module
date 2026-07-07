<?php
/**
 * Eighteentech_OrderIntegration — Unified API result contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

/**
 * Uniform response object returned by every integration endpoint.
 *
 * On success {@see getSuccess()} is true and the entity references are populated.
 * On failure it is false and {@see getErrorCode()} / {@see getErrors()} describe
 * the problem. A PHP stack trace is never exposed through this object.
 */
interface ResultInterface
{
    /**#@+
     * Field name constants.
     */
    public const SUCCESS             = 'success';
    public const STATUS              = 'status';
    public const MESSAGE             = 'message';
    public const ERROR_CODE          = 'error_code';
    public const ERRORS              = 'errors';
    public const ORDER_ID            = 'order_id';
    public const INCREMENT_ID        = 'increment_id';
    public const CUSTOMER_ID         = 'customer_id';
    public const EXTERNAL_ORDER_ID   = 'external_order_id';
    public const ENTITY_ID           = 'entity_id';
    public const ENTITY_INCREMENT_ID = 'entity_increment_id';
    public const LOG_ID              = 'log_id';
    /**#@-*/

    /**
     * Whether the operation succeeded.
     *
     * @return bool
     */
    public function getSuccess(): bool;

    /**
     * @param bool $success
     * @return $this
     */
    public function setSuccess(bool $success): self;

    /**
     * Resulting business status (e.g. order status or "duplicate").
     *
     * @return string|null
     */
    public function getStatus(): ?string;

    /**
     * @param string|null $status
     * @return $this
     */
    public function setStatus(?string $status): self;

    /**
     * Human-readable response message.
     *
     * @return string
     */
    public function getMessage(): string;

    /**
     * @param string $message
     * @return $this
     */
    public function setMessage(string $message): self;

    /**
     * Stable machine error code on failure, null on success.
     *
     * @return string|null
     */
    public function getErrorCode(): ?string;

    /**
     * @param string|null $errorCode
     * @return $this
     */
    public function setErrorCode(?string $errorCode): self;

    /**
     * Detailed validation messages, if any.
     *
     * @return string[]
     */
    public function getErrors(): array;

    /**
     * @param string[] $errors
     * @return $this
     */
    public function setErrors(array $errors): self;

    /**
     * Magento order entity id.
     *
     * @return int|null
     */
    public function getOrderId(): ?int;

    /**
     * @param int|null $orderId
     * @return $this
     */
    public function setOrderId(?int $orderId): self;

    /**
     * Magento order increment id.
     *
     * @return string|null
     */
    public function getIncrementId(): ?string;

    /**
     * @param string|null $incrementId
     * @return $this
     */
    public function setIncrementId(?string $incrementId): self;

    /**
     * Magento customer id.
     *
     * @return int|null
     */
    public function getCustomerId(): ?int;

    /**
     * @param int|null $customerId
     * @return $this
     */
    public function setCustomerId(?int $customerId): self;

    /**
     * External order id echoed back to the caller.
     *
     * @return string|null
     */
    public function getExternalOrderId(): ?string;

    /**
     * @param string|null $externalOrderId
     * @return $this
     */
    public function setExternalOrderId(?string $externalOrderId): self;

    /**
     * Id of a secondary entity created by the call (invoice/shipment).
     *
     * @return int|null
     */
    public function getEntityId(): ?int;

    /**
     * @param int|null $entityId
     * @return $this
     */
    public function setEntityId(?int $entityId): self;

    /**
     * Increment id of a secondary entity created by the call.
     *
     * @return string|null
     */
    public function getEntityIncrementId(): ?string;

    /**
     * @param string|null $entityIncrementId
     * @return $this
     */
    public function setEntityIncrementId(?string $entityIncrementId): self;

    /**
     * Integration log row id associated with this request.
     *
     * @return int|null
     */
    public function getLogId(): ?int;

    /**
     * @param int|null $logId
     * @return $this
     */
    public function setLogId(?int $logId): self;
}
