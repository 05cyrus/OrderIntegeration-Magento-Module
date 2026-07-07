<?php
/**
 * Eighteentech_OrderIntegration — Integration log entity.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Eighteentech\OrderIntegration\Model\ResourceModel\IntegrationLog as IntegrationLogResource;
use Magento\Framework\Model\AbstractModel;

/**
 * @inheritDoc
 */
class IntegrationLog extends AbstractModel implements IntegrationLogInterface
{
    /**
     * @inheritDoc
     */
    protected function _construct()
    {
        $this->_init(IntegrationLogResource::class);
    }

    /**
     * @inheritDoc
     */
    public function getLogId(): ?int
    {
        $value = $this->getData(self::LOG_ID);
        return $value === null ? null : (int) $value;
    }

    /**
     * @inheritDoc
     */
    public function setLogId(int $logId): IntegrationLogInterface
    {
        return $this->setData(self::LOG_ID, $logId);
    }

    /**
     * @inheritDoc
     */
    public function getApiType(): string
    {
        return (string) $this->getData(self::API_TYPE);
    }

    /**
     * @inheritDoc
     */
    public function setApiType(string $apiType): IntegrationLogInterface
    {
        return $this->setData(self::API_TYPE, $apiType);
    }

    /**
     * @inheritDoc
     */
    public function getExternalOrderId(): ?string
    {
        $value = $this->getData(self::EXTERNAL_ORDER_ID);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setExternalOrderId(?string $externalOrderId): IntegrationLogInterface
    {
        return $this->setData(self::EXTERNAL_ORDER_ID, $externalOrderId);
    }

    /**
     * @inheritDoc
     */
    public function getMagentoOrderId(): ?int
    {
        $value = $this->getData(self::MAGENTO_ORDER_ID);
        return $value === null ? null : (int) $value;
    }

    /**
     * @inheritDoc
     */
    public function setMagentoOrderId(?int $magentoOrderId): IntegrationLogInterface
    {
        return $this->setData(self::MAGENTO_ORDER_ID, $magentoOrderId);
    }

    /**
     * @inheritDoc
     */
    public function getIncrementId(): ?string
    {
        $value = $this->getData(self::INCREMENT_ID);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setIncrementId(?string $incrementId): IntegrationLogInterface
    {
        return $this->setData(self::INCREMENT_ID, $incrementId);
    }

    /**
     * @inheritDoc
     */
    public function getCustomerEmail(): ?string
    {
        $value = $this->getData(self::CUSTOMER_EMAIL);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setCustomerEmail(?string $customerEmail): IntegrationLogInterface
    {
        return $this->setData(self::CUSTOMER_EMAIL, $customerEmail);
    }

    /**
     * @inheritDoc
     */
    public function getMobileNumber(): ?string
    {
        $value = $this->getData(self::MOBILE_NUMBER);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setMobileNumber(?string $mobileNumber): IntegrationLogInterface
    {
        return $this->setData(self::MOBILE_NUMBER, $mobileNumber);
    }

    /**
     * @inheritDoc
     */
    public function getRequestJson(): ?string
    {
        $value = $this->getData(self::REQUEST_JSON);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setRequestJson(?string $requestJson): IntegrationLogInterface
    {
        return $this->setData(self::REQUEST_JSON, $requestJson);
    }

    /**
     * @inheritDoc
     */
    public function getResponseJson(): ?string
    {
        $value = $this->getData(self::RESPONSE_JSON);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setResponseJson(?string $responseJson): IntegrationLogInterface
    {
        return $this->setData(self::RESPONSE_JSON, $responseJson);
    }

    /**
     * @inheritDoc
     */
    public function getStatus(): string
    {
        return (string) $this->getData(self::STATUS);
    }

    /**
     * @inheritDoc
     */
    public function setStatus(string $status): IntegrationLogInterface
    {
        return $this->setData(self::STATUS, $status);
    }

    /**
     * @inheritDoc
     */
    public function getErrorCode(): ?string
    {
        $value = $this->getData(self::ERROR_CODE);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setErrorCode(?string $errorCode): IntegrationLogInterface
    {
        return $this->setData(self::ERROR_CODE, $errorCode);
    }

    /**
     * @inheritDoc
     */
    public function getErrorMessage(): ?string
    {
        $value = $this->getData(self::ERROR_MESSAGE);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setErrorMessage(?string $errorMessage): IntegrationLogInterface
    {
        return $this->setData(self::ERROR_MESSAGE, $errorMessage);
    }

    /**
     * @inheritDoc
     */
    public function getRetryCount(): int
    {
        return (int) $this->getData(self::RETRY_COUNT);
    }

    /**
     * @inheritDoc
     */
    public function setRetryCount(int $retryCount): IntegrationLogInterface
    {
        return $this->setData(self::RETRY_COUNT, $retryCount);
    }

    /**
     * @inheritDoc
     */
    public function getMaxRetryCount(): int
    {
        return (int) $this->getData(self::MAX_RETRY_COUNT);
    }

    /**
     * @inheritDoc
     */
    public function setMaxRetryCount(int $maxRetryCount): IntegrationLogInterface
    {
        return $this->setData(self::MAX_RETRY_COUNT, $maxRetryCount);
    }

    /**
     * @inheritDoc
     */
    public function getExecutionTime(): ?float
    {
        $value = $this->getData(self::EXECUTION_TIME);
        return $value === null ? null : (float) $value;
    }

    /**
     * @inheritDoc
     */
    public function setExecutionTime(?float $executionTime): IntegrationLogInterface
    {
        return $this->setData(self::EXECUTION_TIME, $executionTime);
    }

    /**
     * @inheritDoc
     */
    public function getRequestTime(): ?string
    {
        $value = $this->getData(self::REQUEST_TIME);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setRequestTime(?string $requestTime): IntegrationLogInterface
    {
        return $this->setData(self::REQUEST_TIME, $requestTime);
    }

    /**
     * @inheritDoc
     */
    public function getResponseTime(): ?string
    {
        $value = $this->getData(self::RESPONSE_TIME);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setResponseTime(?string $responseTime): IntegrationLogInterface
    {
        return $this->setData(self::RESPONSE_TIME, $responseTime);
    }

    /**
     * @inheritDoc
     */
    public function getLastRetryAt(): ?string
    {
        $value = $this->getData(self::LAST_RETRY_AT);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setLastRetryAt(?string $lastRetryAt): IntegrationLogInterface
    {
        return $this->setData(self::LAST_RETRY_AT, $lastRetryAt);
    }

    /**
     * @inheritDoc
     */
    public function getCreatedAt(): ?string
    {
        $value = $this->getData(self::CREATED_AT);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setCreatedAt(?string $createdAt): IntegrationLogInterface
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }

    /**
     * @inheritDoc
     */
    public function getUpdatedAt(): ?string
    {
        $value = $this->getData(self::UPDATED_AT);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setUpdatedAt(?string $updatedAt): IntegrationLogInterface
    {
        return $this->setData(self::UPDATED_AT, $updatedAt);
    }
}
