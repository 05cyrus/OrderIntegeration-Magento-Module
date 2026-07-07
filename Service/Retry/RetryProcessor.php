<?php
/**
 * Eighteentech_OrderIntegration — Drives automatic and manual re-pushes.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service\Retry;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\IntegrationLogRepositoryInterface;
use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Eighteentech\OrderIntegration\Helper\Config;
use Eighteentech\OrderIntegration\Logger\Logger;
use Eighteentech\OrderIntegration\Model\LogStatus;
use Eighteentech\OrderIntegration\Model\ResourceModel\IntegrationLog\CollectionFactory;
use Eighteentech\OrderIntegration\Service\RequestProcessor;
use Magento\Framework\Phrase;
use Magento\Framework\Stdlib\DateTime\DateTime;

/**
 * Selects eligible failed records and re-runs them through {@see RequestProcessor},
 * respecting the configurable retry interval and the per-record max retry count.
 */
class RetryProcessor
{
    /**
     * @param CollectionFactory                 $collectionFactory
     * @param RetryDispatcher                   $dispatcher
     * @param RequestProcessor                  $requestProcessor
     * @param IntegrationLogRepositoryInterface $logRepository
     * @param Config                            $config
     * @param DateTime                          $dateTime
     * @param Logger                            $logger
     */
    public function __construct(
        private readonly CollectionFactory $collectionFactory,
        private readonly RetryDispatcher $dispatcher,
        private readonly RequestProcessor $requestProcessor,
        private readonly IntegrationLogRepositoryInterface $logRepository,
        private readonly Config $config,
        private readonly DateTime $dateTime,
        private readonly Logger $logger
    ) {
    }

    /**
     * Process the queue of eligible failed records.
     *
     * @param string[]  $apiTypes Restrict to these api types (empty = all).
     * @param int|null  $limit    Max records to process (null = configured batch size).
     * @return array{processed: int, succeeded: int, failed: int, skipped: bool}
     */
    public function processQueue(array $apiTypes = [], ?int $limit = null): array
    {
        $stats = ['processed' => 0, 'succeeded' => 0, 'failed' => 0, 'skipped' => false];

        if (!$this->config->isRetryEnabled()) {
            $stats['skipped'] = true;
            return $stats;
        }

        $cutoff = $this->dateTime->gmtDate(
            'Y-m-d H:i:s',
            strtotime('-' . $this->config->getRetryIntervalMinutes() . ' minutes', (int) $this->dateTime->gmtTimestamp())
        );
        $batch = $limit ?? $this->config->getRetryBatchSize();

        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('status', ['in' => LogStatus::retryable()]);
        $collection->addFieldToFilter('last_retry_at', [['null' => true], ['lteq' => $cutoff]]);
        $collection->getSelect()->where('main_table.retry_count < main_table.max_retry_count');
        if ($apiTypes) {
            $collection->addFieldToFilter('api_type', ['in' => $apiTypes]);
        }
        $collection->setOrder('log_id', 'ASC');
        $collection->setPageSize($batch);
        $collection->setCurPage(1);

        /** @var IntegrationLogInterface $log */
        foreach ($collection as $log) {
            $stats['processed']++;
            $result = $this->runRetry($log);
            if ($result !== null && $result->getSuccess()) {
                $stats['succeeded']++;
            } else {
                $stats['failed']++;
            }
        }

        if ($stats['processed'] > 0) {
            $this->logger->info(sprintf(
                '[order_integration] retry run: processed=%d succeeded=%d failed=%d',
                $stats['processed'],
                $stats['succeeded'],
                $stats['failed']
            ));
        }

        return $stats;
    }

    /**
     * Re-run a single log record. Returns the result, or null when it could not
     * even be rebuilt (in which case the record is parked for manual action).
     *
     * @param IntegrationLogInterface $log
     * @return ResultInterface|null
     */
    public function runRetry(IntegrationLogInterface $log): ?ResultInterface
    {
        try {
            $request = $this->dispatcher->rebuild($log);
        } catch (IntegrationException $e) {
            $log->setStatus(LogStatus::MANUAL_ACTION_REQUIRED);
            $log->setErrorCode($e->getErrorCode());
            $log->setErrorMessage($e->getMessage());
            $this->saveQuietly($log);
            return null;
        }

        return $this->requestProcessor->process($log->getApiType(), $request, $log);
    }

    /**
     * Manual retry of a single record (admin grid / CLI).
     *
     * @param int  $logId
     * @param bool $force Allow exceeding the configured max retry count.
     * @return ResultInterface
     * @throws IntegrationException
     */
    public function retryById(int $logId, bool $force = false): ResultInterface
    {
        $log = $this->logRepository->getById($logId);

        if ($log->getStatus() === LogStatus::SUCCESS) {
            throw new IntegrationException(
                new Phrase('Log #%1 already completed successfully; nothing to retry.', [$logId]),
                ErrorCode::RETRY_NOT_ALLOWED
            );
        }

        if (!$force && $log->getRetryCount() >= $log->getMaxRetryCount()) {
            throw new IntegrationException(
                new Phrase(
                    'Log #%1 has reached its maximum retry count (%2). Confirm to force another attempt.',
                    [$logId, $log->getMaxRetryCount()]
                ),
                ErrorCode::RETRY_LIMIT_REACHED
            );
        }

        $request = $this->dispatcher->rebuild($log);
        return $this->requestProcessor->process($log->getApiType(), $request, $log);
    }

    /**
     * @param IntegrationLogInterface $log
     * @return void
     */
    private function saveQuietly(IntegrationLogInterface $log): void
    {
        try {
            $this->logRepository->save($log);
        } catch (\Throwable $e) {
            $this->logger->critical('[order_integration] could not park log for manual action: ' . $e->getMessage());
        }
    }
}
