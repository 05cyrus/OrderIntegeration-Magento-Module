<?php
/**
 * Eighteentech_OrderIntegration — Config helper
 * Typed accessors for every system.xml field. No hardcoded behaviour elsewhere.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Helper;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    private const PREFIX = 'order_integration/';

    // General
    private const GENERAL_ENABLED   = self::PREFIX . 'general/enabled';
    private const GENERAL_DEBUG     = self::PREFIX . 'general/debug_logging';

    // Customer mapping
    private const CUSTOMER_MOBILE_ATTRIBUTE = self::PREFIX . 'customer/mobile_attribute';
    private const CUSTOMER_DEFAULT_GROUP    = self::PREFIX . 'customer/default_group';

    // Retry
    private const RETRY_ENABLED      = self::PREFIX . 'retry/enabled';
    private const RETRY_MAX_COUNT    = self::PREFIX . 'retry/max_retry_count';
    private const RETRY_INTERVAL_MIN = self::PREFIX . 'retry/interval_minutes';
    private const RETRY_CRON_ENABLED = self::PREFIX . 'retry/cron_enabled';
    private const RETRY_BATCH_SIZE   = self::PREFIX . 'retry/batch_size';

    // Logging / housekeeping
    private const LOG_CLEANUP_ENABLED = self::PREFIX . 'log/cleanup_enabled';
    private const LOG_RETENTION_DAYS  = self::PREFIX . 'log/retention_days';

    public const DEFAULT_MAX_RETRY_COUNT = 3;
    public const DEFAULT_RETRY_INTERVAL  = 10;
    public const DEFAULT_BATCH_SIZE      = 50;
    public const DEFAULT_RETENTION_DAYS  = 90;
    public const DEFAULT_MOBILE_ATTRIBUTE = 'mobile_number';

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    /**
     * Whether the integration module is enabled.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isModuleEnabled(?int $storeId = null): bool
    {
        return $this->flag(self::GENERAL_ENABLED, $storeId);
    }

    /**
     * @param int|null $storeId
     * @return bool
     */
    public function isDebugLoggingEnabled(?int $storeId = null): bool
    {
        return $this->flag(self::GENERAL_DEBUG, $storeId);
    }

    /**
     * Customer attribute code that stores the mobile number.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getMobileAttributeCode(?int $storeId = null): string
    {
        $code = trim((string) $this->value(self::CUSTOMER_MOBILE_ATTRIBUTE, $storeId));
        return $code !== '' ? $code : self::DEFAULT_MOBILE_ATTRIBUTE;
    }

    /**
     * Default customer group id for newly created customers.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getDefaultCustomerGroupId(?int $storeId = null): int
    {
        $value = $this->value(self::CUSTOMER_DEFAULT_GROUP, $storeId);
        return $value === null || $value === '' ? 1 : (int) $value;
    }

    /**
     * Whether the automatic retry mechanism is enabled.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isRetryEnabled(?int $storeId = null): bool
    {
        return $this->flag(self::RETRY_ENABLED, $storeId);
    }

    /**
     * Maximum number of automatic retries. Defaults to 3, never below zero.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getMaxRetryCount(?int $storeId = null): int
    {
        $value = $this->value(self::RETRY_MAX_COUNT, $storeId);
        if ($value === null || $value === '') {
            return self::DEFAULT_MAX_RETRY_COUNT;
        }

        return max(0, (int) $value);
    }

    /**
     * Minimum interval (minutes) between automatic retries of the same record.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getRetryIntervalMinutes(?int $storeId = null): int
    {
        $value = $this->value(self::RETRY_INTERVAL_MIN, $storeId);
        if ($value === null || $value === '') {
            return self::DEFAULT_RETRY_INTERVAL;
        }

        return max(0, (int) $value);
    }

    /**
     * Whether the cron should automatically process failed records.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isCronRetryEnabled(?int $storeId = null): bool
    {
        return $this->flag(self::RETRY_CRON_ENABLED, $storeId);
    }

    /**
     * Number of failed records a single cron run will process.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getRetryBatchSize(?int $storeId = null): int
    {
        $value = $this->value(self::RETRY_BATCH_SIZE, $storeId);
        if ($value === null || $value === '') {
            return self::DEFAULT_BATCH_SIZE;
        }

        return max(1, (int) $value);
    }

    /**
     * Whether the log cleanup cron is enabled.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isLogCleanupEnabled(?int $storeId = null): bool
    {
        return $this->flag(self::LOG_CLEANUP_ENABLED, $storeId);
    }

    /**
     * Days to retain successful/terminal log rows before cleanup prunes them.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getLogRetentionDays(?int $storeId = null): int
    {
        $value = $this->value(self::LOG_RETENTION_DAYS, $storeId);
        if ($value === null || $value === '') {
            return self::DEFAULT_RETENTION_DAYS;
        }

        return max(1, (int) $value);
    }

    /**
     * Read a raw config value at store scope.
     *
     * @param string   $path
     * @param int|null $storeId
     * @return mixed
     */
    private function value(string $path, ?int $storeId)
    {
        return $this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * Read a boolean flag at store scope.
     *
     * @param string   $path
     * @param int|null $storeId
     * @return bool
     */
    private function flag(string $path, ?int $storeId): bool
    {
        return $this->scopeConfig->isSetFlag($path, ScopeInterface::SCOPE_STORE, $storeId);
    }
}
