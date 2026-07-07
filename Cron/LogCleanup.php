<?php
/**
 * Eighteentech_OrderIntegration — Cron: prune old successful logs.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Cron;

use Eighteentech\OrderIntegration\Helper\Config;
use Eighteentech\OrderIntegration\Logger\Logger;
use Eighteentech\OrderIntegration\Service\LogCleaner;

/**
 * Housekeeping job that removes old successful integration logs.
 */
class LogCleanup
{
    /**
     * @param LogCleaner $logCleaner
     * @param Config     $config
     * @param Logger     $logger
     */
    public function __construct(
        private readonly LogCleaner $logCleaner,
        private readonly Config $config,
        private readonly Logger $logger
    ) {
    }

    /**
     * @return void
     */
    public function execute(): void
    {
        if (!$this->config->isLogCleanupEnabled()) {
            return;
        }

        try {
            $deleted = $this->logCleaner->prune();
            if ($deleted > 0) {
                $this->logger->info(sprintf('[order_integration] log cleanup removed %d old success row(s).', $deleted));
            }
        } catch (\Throwable $e) {
            $this->logger->error('[order_integration] log cleanup cron failed: ' . $e->getMessage());
        }
    }
}
