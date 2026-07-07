<?php
/**
 * Eighteentech_OrderIntegration — Integration log entity contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

/**
 * Represents one logged integration request and its retry bookkeeping.
 */
interface IntegrationLogInterface
{
    /**#@+
     * Column / field name constants.
     */
    public const LOG_ID            = 'log_id';
    public const API_TYPE          = 'api_type';
    public const EXTERNAL_ORDER_ID = 'external_order_id';
    public const MAGENTO_ORDER_ID  = 'magento_order_id';
    public const INCREMENT_ID      = 'increment_id';
    public const CUSTOMER_EMAIL    = 'customer_email';
    public const MOBILE_NUMBER     = 'mobile_number';
    public const REQUEST_JSON      = 'request_json';
    public const RESPONSE_JSON     = 'response_json';
    public const STATUS            = 'status';
    public const ERROR_CODE        = 'error_code';
    public const ERROR_MESSAGE     = 'error_message';
    public const RETRY_COUNT       = 'retry_count';
    public const MAX_RETRY_COUNT   = 'max_retry_count';
    public const EXECUTION_TIME    = 'execution_time';
    public const REQUEST_TIME      = 'request_time';
    public const RESPONSE_TIME     = 'response_time';
    public const LAST_RETRY_AT     = 'last_retry_at';
    public const CREATED_AT        = 'created_at';
    public const UPDATED_AT        = 'updated_at';
    /**#@-*/

    /**
     * @return int|null
     */
    public function getLogId(): ?int;

    /**
     * @param int $logId
     * @return $this
     */
    public function setLogId(int $logId): self;

    /**
     * @return string
     */
    public function getApiType(): string;

    /**
     * @param string $apiType
     * @return $this
     */
    public function setApiType(string $apiType): self;

    /**
     * @return string|null
     */
    public function getExternalOrderId(): ?string;

    /**
     * @param string|null $externalOrderId
     * @return $this
     */
    public function setExternalOrderId(?string $externalOrderId): self;

    /**
     * @return int|null
     */
    public function getMagentoOrderId(): ?int;

    /**
     * @param int|null $magentoOrderId
     * @return $this
     */
    public function setMagentoOrderId(?int $magentoOrderId): self;

    /**
     * @return string|null
     */
    public function getIncrementId(): ?string;

    /**
     * @param string|null $incrementId
     * @return $this
     */
    public function setIncrementId(?string $incrementId): self;

    /**
     * @return string|null
     */
    public function getCustomerEmail(): ?string;

    /**
     * @param string|null $customerEmail
     * @return $this
     */
    public function setCustomerEmail(?string $customerEmail): self;

    /**
     * @return string|null
     */
    public function getMobileNumber(): ?string;

    /**
     * @param string|null $mobileNumber
     * @return $this
     */
    public function setMobileNumber(?string $mobileNumber): self;

    /**
     * @return string|null
     */
    public function getRequestJson(): ?string;

    /**
     * @param string|null $requestJson
     * @return $this
     */
    public function setRequestJson(?string $requestJson): self;

    /**
     * @return string|null
     */
    public function getResponseJson(): ?string;

    /**
     * @param string|null $responseJson
     * @return $this
     */
    public function setResponseJson(?string $responseJson): self;

    /**
     * @return string
     */
    public function getStatus(): string;

    /**
     * @param string $status
     * @return $this
     */
    public function setStatus(string $status): self;

    /**
     * @return string|null
     */
    public function getErrorCode(): ?string;

    /**
     * @param string|null $errorCode
     * @return $this
     */
    public function setErrorCode(?string $errorCode): self;

    /**
     * @return string|null
     */
    public function getErrorMessage(): ?string;

    /**
     * @param string|null $errorMessage
     * @return $this
     */
    public function setErrorMessage(?string $errorMessage): self;

    /**
     * @return int
     */
    public function getRetryCount(): int;

    /**
     * @param int $retryCount
     * @return $this
     */
    public function setRetryCount(int $retryCount): self;

    /**
     * @return int
     */
    public function getMaxRetryCount(): int;

    /**
     * @param int $maxRetryCount
     * @return $this
     */
    public function setMaxRetryCount(int $maxRetryCount): self;

    /**
     * @return float|null
     */
    public function getExecutionTime(): ?float;

    /**
     * @param float|null $executionTime
     * @return $this
     */
    public function setExecutionTime(?float $executionTime): self;

    /**
     * @return string|null
     */
    public function getRequestTime(): ?string;

    /**
     * @param string|null $requestTime
     * @return $this
     */
    public function setRequestTime(?string $requestTime): self;

    /**
     * @return string|null
     */
    public function getResponseTime(): ?string;

    /**
     * @param string|null $responseTime
     * @return $this
     */
    public function setResponseTime(?string $responseTime): self;

    /**
     * @return string|null
     */
    public function getLastRetryAt(): ?string;

    /**
     * @param string|null $lastRetryAt
     * @return $this
     */
    public function setLastRetryAt(?string $lastRetryAt): self;

    /**
     * @return string|null
     */
    public function getCreatedAt(): ?string;

    /**
     * @param string|null $createdAt
     * @return $this
     */
    public function setCreatedAt(?string $createdAt): self;

    /**
     * @return string|null
     */
    public function getUpdatedAt(): ?string;

    /**
     * @param string|null $updatedAt
     * @return $this
     */
    public function setUpdatedAt(?string $updatedAt): self;
}
