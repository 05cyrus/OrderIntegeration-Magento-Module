<?php
/**
 * Eighteentech_OrderIntegration — Prunes old successful log rows.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service;

use Eighteentech\OrderIntegration\Helper\Config;
use Eighteentech\OrderIntegration\Model\LogStatus;
use Eighteentech\OrderIntegration\Model\ResourceModel\IntegrationLog as IntegrationLogResource;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Stdlib\DateTime\DateTime;

/**
 * Deletes SUCCESS log rows older than the configured retention window. Failed and
 * manual-action records are deliberately retained for audit/triage.
 */
class LogCleaner
{
    /**
     * @param ResourceConnection $resource
     * @param Config             $config
     * @param DateTime           $dateTime
     */
    public function __construct(
        private readonly ResourceConnection $resource,
        private readonly Config $config,
        private readonly DateTime $dateTime
    ) {
    }

    /**
     * Prune old successful logs. Returns the number of rows deleted.
     *
     * @return int
     */
    public function prune(): int
    {
        $connection = $this->resource->getConnection();
        $table = $this->resource->getTableName(IntegrationLogResource::MAIN_TABLE);
        $cutoff = $this->dateTime->gmtDate(
            'Y-m-d H:i:s',
            strtotime('-' . $this->config->getLogRetentionDays() . ' days', (int) $this->dateTime->gmtTimestamp())
        );

        return (int) $connection->delete(
            $table,
            [
                'status = ?' => LogStatus::SUCCESS,
                'created_at < ?' => $cutoff,
            ]
        );
    }
}
