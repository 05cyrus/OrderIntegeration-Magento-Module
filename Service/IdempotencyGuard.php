<?php
/**
 * Eighteentech_OrderIntegration — Idempotency / concurrency lock.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service;

use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Magento\Framework\Lock\LockManagerInterface;
use Magento\Framework\Phrase;

/**
 * Serializes concurrent processing of the same external order id using a named
 * (DB-backed) lock, so simultaneous deliveries / retries cannot create duplicate
 * orders. Pair {@see lock()} with {@see unlock()} in a try/finally.
 */
class IdempotencyGuard
{
    private const LOCK_PREFIX     = 'eighteentech_oi_order_';
    private const ACQUIRE_TIMEOUT = 10;

    /**
     * @param LockManagerInterface $lockManager
     */
    public function __construct(
        private readonly LockManagerInterface $lockManager
    ) {
    }

    /**
     * Acquire the lock for an external order id.
     *
     * @param string $externalOrderId
     * @return void
     * @throws IntegrationException When the lock cannot be acquired in time.
     */
    public function lock(string $externalOrderId): void
    {
        $name = $this->name($externalOrderId);
        if (!$this->lockManager->lock($name, self::ACQUIRE_TIMEOUT)) {
            throw new IntegrationException(
                new Phrase('Another request for external order id "%1" is already being processed.', [$externalOrderId]),
                ErrorCode::CONCURRENT_REQUEST
            );
        }
    }

    /**
     * Release the lock for an external order id.
     *
     * @param string $externalOrderId
     * @return void
     */
    public function unlock(string $externalOrderId): void
    {
        $this->lockManager->unlock($this->name($externalOrderId));
    }

    /**
     * Build a deterministic, length-bounded lock name.
     *
     * @param string $externalOrderId
     * @return string
     */
    private function name(string $externalOrderId): string
    {
        return self::LOCK_PREFIX . sha1($externalOrderId);
    }
}
