<?php
/**
 * Eighteentech_OrderIntegration — Cron: retry failed order creations.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Cron;

use Eighteentech\OrderIntegration\Helper\Config;
use Eighteentech\OrderIntegration\Logger\Logger;
use Eighteentech\OrderIntegration\Model\ApiType;
use Eighteentech\OrderIntegration\Service\Retry\RetryProcessor;

/**
 * Re-pushes failed order-creation requests on a schedule.
 */
class RetryOrderCreation
{
    /**
     * @param RetryProcessor $retryProcessor
     * @param Config         $config
     * @param Logger         $logger
     */
    public function __construct(
        private readonly RetryProcessor $retryProcessor,
        private readonly Config $config,
        private readonly Logger $logger
    ) {
    }

    /**
     * @return void
     */
    public function execute(): void
    {
        if (!$this->config->isCronRetryEnabled()) {
            return;
        }

        try {
            $this->retryProcessor->processQueue([ApiType::ORDER_CREATE]);
        } catch (\Throwable $e) {
            $this->logger->error('[order_integration] order-creation retry cron failed: ' . $e->getMessage());
        }
    }
}
