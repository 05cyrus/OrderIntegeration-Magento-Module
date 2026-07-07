<?php
/**
 * Eighteentech_OrderIntegration — Admin block: single log detail.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Block\Adminhtml\Log;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Eighteentech\OrderIntegration\Api\IntegrationLogRepositoryInterface;
use Eighteentech\OrderIntegration\Model\ApiType;
use Eighteentech\OrderIntegration\Model\LogStatus;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\Serialize\Serializer\Json;

/**
 * Supplies the integration-log detail template with request/response JSON,
 * error info and retry metadata.
 */
class View extends Template
{
    /**
     * @var IntegrationLogInterface|null|false
     */
    private $log = false;

    /**
     * @param Context                           $context
     * @param IntegrationLogRepositoryInterface $logRepository
     * @param Json                              $json
     * @param array<string, mixed>              $data
     */
    public function __construct(
        Context $context,
        private readonly IntegrationLogRepositoryInterface $logRepository,
        private readonly Json $json,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Load the requested log, memoizing the (possibly null) result.
     *
     * @return IntegrationLogInterface|null
     */
    public function getLog(): ?IntegrationLogInterface
    {
        if ($this->log === false) {
            $this->log = null;
            $id = (int) $this->getRequest()->getParam('id');
            if ($id > 0) {
                try {
                    $this->log = $this->logRepository->getById($id);
                } catch (\Throwable $e) {
                    $this->log = null;
                }
            }
        }

        return $this->log;
    }

    /**
     * Pretty-print a JSON string for display; falls back to the raw value.
     *
     * @param string|null $jsonString
     * @return string
     */
    public function getPrettyJson(?string $jsonString): string
    {
        if ($jsonString === null || trim($jsonString) === '') {
            return '';
        }
        try {
            $decoded = $this->json->unserialize($jsonString);
            return (string) json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            return $jsonString;
        }
    }

    /**
     * @param string $apiType
     * @return string
     */
    public function getApiTypeLabel(string $apiType): string
    {
        return ApiType::labels()[$apiType] ?? $apiType;
    }

    /**
     * @param string $status
     * @return string
     */
    public function getStatusLabel(string $status): string
    {
        return LogStatus::labels()[$status] ?? $status;
    }

    /**
     * @return bool
     */
    public function isRetryable(): bool
    {
        $log = $this->getLog();
        return $log !== null && $log->getStatus() !== LogStatus::SUCCESS;
    }

    /**
     * @return string
     */
    public function getRetryUrl(): string
    {
        return $this->getUrl('*/*/retry', ['id' => $this->logId()]);
    }

    /**
     * @return string
     */
    public function getForceRetryUrl(): string
    {
        return $this->getUrl('*/*/retry', ['id' => $this->logId(), 'force' => 1]);
    }

    /**
     * @return string
     */
    public function getBackUrl(): string
    {
        return $this->getUrl('*/*/index');
    }

    /**
     * @return int
     */
    private function logId(): int
    {
        $log = $this->getLog();
        return $log !== null && $log->getLogId() !== null ? (int) $log->getLogId() : 0;
    }
}
