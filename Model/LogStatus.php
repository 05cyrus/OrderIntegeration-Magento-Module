<?php
/**
 * Eighteentech_OrderIntegration — Log/retry status registry.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model;

/**
 * Lifecycle of a single logged integration request.
 */
final class LogStatus
{
    public const PENDING                = 'pending';
    public const PROCESSING             = 'processing';
    public const SUCCESS                = 'success';
    public const FAILED                 = 'failed';
    public const RETRYING               = 'retrying';
    public const RETRY_EXHAUSTED        = 'retry_exhausted';
    public const MANUAL_ACTION_REQUIRED = 'manual_action_required';

    /**
     * Human-readable labels keyed by status.
     *
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::PENDING                => 'Pending',
            self::PROCESSING             => 'Processing',
            self::SUCCESS                => 'Success',
            self::FAILED                 => 'Failed',
            self::RETRYING               => 'Retrying',
            self::RETRY_EXHAUSTED        => 'Retry Exhausted',
            self::MANUAL_ACTION_REQUIRED => 'Manual Action Required',
        ];
    }

    /**
     * Statuses that the cron is allowed to pick up for an automatic re-push.
     *
     * @return string[]
     */
    public static function retryable(): array
    {
        return [self::FAILED, self::RETRYING];
    }

    /**
     * Terminal statuses — no further automatic processing happens.
     *
     * @return string[]
     */
    public static function terminal(): array
    {
        return [self::SUCCESS, self::RETRY_EXHAUSTED, self::MANUAL_ACTION_REQUIRED];
    }

    /**
     * Non-instantiable constant holder.
     */
    private function __construct()
    {
    }
}
