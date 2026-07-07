<?php
/**
 * Eighteentech_OrderIntegration — Unified API result implementation.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Data;

use Eighteentech\OrderIntegration\Api\Data\ResultInterface;

/**
 * @inheritDoc
 */
class Result implements ResultInterface
{
    /** @var bool */
    private $success = false;

    /** @var string|null */
    private $status;

    /** @var string */
    private $message = '';

    /** @var string|null */
    private $errorCode;

    /** @var string[] */
    private $errors = [];

    /** @var int|null */
    private $orderId;

    /** @var string|null */
    private $incrementId;

    /** @var int|null */
    private $customerId;

    /** @var string|null */
    private $externalOrderId;

    /** @var int|null */
    private $entityId;

    /** @var string|null */
    private $entityIncrementId;

    /** @var int|null */
    private $logId;

    /**
     * @inheritDoc
     */
    public function getSuccess(): bool
    {
        return $this->success;
    }

    /**
     * @inheritDoc
     */
    public function setSuccess(bool $success): ResultInterface
    {
        $this->success = $success;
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
    public function setStatus(?string $status): ResultInterface
    {
        $this->status = $status;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @inheritDoc
     */
    public function setMessage(string $message): ResultInterface
    {
        $this->message = $message;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    /**
     * @inheritDoc
     */
    public function setErrorCode(?string $errorCode): ResultInterface
    {
        $this->errorCode = $errorCode;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * @inheritDoc
     */
    public function setErrors(array $errors): ResultInterface
    {
        $this->errors = array_values($errors);
        return $this;
    }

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
    public function setOrderId(?int $orderId): ResultInterface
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
    public function setIncrementId(?string $incrementId): ResultInterface
    {
        $this->incrementId = $incrementId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getCustomerId(): ?int
    {
        return $this->customerId;
    }

    /**
     * @inheritDoc
     */
    public function setCustomerId(?int $customerId): ResultInterface
    {
        $this->customerId = $customerId;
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
    public function setExternalOrderId(?string $externalOrderId): ResultInterface
    {
        $this->externalOrderId = $externalOrderId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getEntityId(): ?int
    {
        return $this->entityId;
    }

    /**
     * @inheritDoc
     */
    public function setEntityId(?int $entityId): ResultInterface
    {
        $this->entityId = $entityId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getEntityIncrementId(): ?string
    {
        return $this->entityIncrementId;
    }

    /**
     * @inheritDoc
     */
    public function setEntityIncrementId(?string $entityIncrementId): ResultInterface
    {
        $this->entityIncrementId = $entityIncrementId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getLogId(): ?int
    {
        return $this->logId;
    }

    /**
     * @inheritDoc
     */
    public function setLogId(?int $logId): ResultInterface
    {
        $this->logId = $logId;
        return $this;
    }
}
