<?php
/**
 * Eighteentech_OrderIntegration — Logging + exception + retry orchestrator.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Eighteentech\OrderIntegration\Api\Data\OrderIdentityInterface;
use Eighteentech\OrderIntegration\Api\Data\OrderRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterfaceFactory;
use Eighteentech\OrderIntegration\Api\IntegrationLogRepositoryInterface;
use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Eighteentech\OrderIntegration\Helper\Config;
use Eighteentech\OrderIntegration\Logger\Logger;
use Eighteentech\OrderIntegration\Model\IntegrationLogFactory;
use Eighteentech\OrderIntegration\Model\LogStatus;
use Magento\Framework\Reflection\DataObjectProcessor;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\Stdlib\DateTime\DateTime;

/**
 * Wraps every API invocation with: pre-flight logging, precise timing, uniform
 * exception handling (never leaking stack traces), and retry-count bookkeeping.
 *
 * Used on the live path (`$existingLog` = null, a new log row is created) and on
 * the retry path (an existing log row is re-run and its counters advanced).
 */
class RequestProcessor
{
    /**
     * @param IntegrationLogRepositoryInterface $logRepository
     * @param IntegrationLogFactory             $logFactory
     * @param ResultInterfaceFactory            $resultFactory
     * @param DataObjectProcessor               $dataObjectProcessor
     * @param Json                              $json
     * @param DateTime                          $dateTime
     * @param Config                            $config
     * @param Logger                            $logger
     * @param RawRequestProvider                $rawRequestProvider
     * @param array<string, RequestHandlerInterface> $handlers Keyed by api_type (di.xml).
     */
    public function __construct(
        private readonly IntegrationLogRepositoryInterface $logRepository,
        private readonly IntegrationLogFactory $logFactory,
        private readonly ResultInterfaceFactory $resultFactory,
        private readonly DataObjectProcessor $dataObjectProcessor,
        private readonly Json $json,
        private readonly DateTime $dateTime,
        private readonly Config $config,
        private readonly Logger $logger,
        private readonly RawRequestProvider $rawRequestProvider,
        private readonly array $handlers = []
    ) {
    }

    /**
     * Process a request, logging and recording the outcome.
     *
     * @param string                       $apiType
     * @param object                       $request
     * @param IntegrationLogInterface|null $existingLog Non-null on the retry path.
     * @return ResultInterface
     */
    public function process(string $apiType, object $request, ?IntegrationLogInterface $existingLog = null): ResultInterface
    {
        $log = $existingLog ?? $this->logFactory->create();
        $now = $this->dateTime->gmtDate();

        if ($existingLog === null) {
            $log->setApiType($apiType);
            $log->setStatus(LogStatus::PROCESSING);
            $log->setRetryCount(0);
            $log->setMaxRetryCount($this->resolveMaxRetry($request));
            $log->setRequestJson($this->captureRequestJson($apiType, $request));
            $log->setRequestTime($now);
            $this->prefillFromRequest($log, $request);
        } else {
            $log->setRetryCount($log->getRetryCount() + 1);
            $log->setStatus(LogStatus::RETRYING);
            $log->setLastRetryAt($now);
            $log->setRequestTime($now);
        }
        $this->safeSave($log);

        $start = microtime(true);
        try {
            $handler = $this->resolveHandler($apiType);
            $result = $handler->handle($request, $log);
            $this->recordSuccess($log, $result, $start);
            return $result;
        } catch (IntegrationException $e) {
            $this->logger->warning(
                sprintf('[order_integration] %s failed [%s]: %s', $apiType, $e->getErrorCode(), $e->getMessage())
            );
            $result = $this->failureResult($e->getMessage(), $e->getErrorCode(), $e->getDetails(), $log);
            $this->recordFailure($log, $result, $e->getErrorCode(), $e->getMessage(), $start);
            return $result;
        } catch (\Throwable $e) {
            $this->logger->critical(
                sprintf('[order_integration] %s internal error: %s', $apiType, $e->getMessage()),
                ['exception' => (string) $e]
            );
            $message = 'An internal error occurred while processing the request.';
            $result = $this->failureResult($message, ErrorCode::INTERNAL_ERROR, [], $log);
            $this->recordFailure($log, $result, ErrorCode::INTERNAL_ERROR, $e->getMessage(), $start);
            return $result;
        }
    }

    /**
     * @param string $apiType
     * @return RequestHandlerInterface
     * @throws IntegrationException
     */
    private function resolveHandler(string $apiType): RequestHandlerInterface
    {
        if (!isset($this->handlers[$apiType]) || !$this->handlers[$apiType] instanceof RequestHandlerInterface) {
            throw new IntegrationException(
                __('No handler is registered for api type "%1".', $apiType),
                ErrorCode::INTERNAL_ERROR
            );
        }

        return $this->handlers[$apiType];
    }

    /**
     * @param object $request
     * @return int
     */
    private function resolveMaxRetry(object $request): int
    {
        $max = $this->config->getMaxRetryCount();
        if ($request instanceof OrderRequestInterface && $request->getMaxRetryCount() !== null) {
            $max = max(0, (int) $request->getMaxRetryCount());
        }

        return $max;
    }

    /**
     * Capture the exact request body for the log: raw HTTP body when available,
     * otherwise a serialization of the typed DTO (used on the retry path).
     *
     * @param string $apiType
     * @param object $request
     * @return string
     */
    private function captureRequestJson(string $apiType, object $request): string
    {
        $raw = $this->rawRequestProvider->getRawBody();
        if ($raw !== null) {
            return $raw;
        }

        $type = RequestTypeMap::forApiType($apiType);
        if ($type !== null) {
            try {
                return $this->json->serialize($this->dataObjectProcessor->buildOutputDataArray($request, $type));
            } catch (\Throwable $e) {
                $this->logger->warning('[order_integration] could not serialize request: ' . $e->getMessage());
            }
        }

        return $this->json->serialize([]);
    }

    /**
     * @param IntegrationLogInterface $log
     * @param object                  $request
     * @return void
     */
    private function prefillFromRequest(IntegrationLogInterface $log, object $request): void
    {
        if ($request instanceof OrderRequestInterface) {
            $external = trim((string) $request->getExternalOrderId());
            $log->setExternalOrderId($external !== '' ? $external : null);
            $customer = $request->getCustomer();
            if ($customer !== null) {
                $log->setCustomerEmail($customer->getEmail());
                $log->setMobileNumber($customer->getMobile());
            }
            return;
        }

        if ($request instanceof OrderIdentityInterface) {
            if ($request->getExternalOrderId()) {
                $log->setExternalOrderId((string) $request->getExternalOrderId());
            }
            if ($request->getIncrementId()) {
                $log->setIncrementId((string) $request->getIncrementId());
            }
            if ($request->getOrderId()) {
                $log->setMagentoOrderId((int) $request->getOrderId());
            }
        }
    }

    /**
     * @param IntegrationLogInterface $log
     * @param ResultInterface         $result
     * @param float                   $start
     * @return void
     */
    private function recordSuccess(IntegrationLogInterface $log, ResultInterface $result, float $start): void
    {
        $result->setLogId($log->getLogId() !== null ? (int) $log->getLogId() : null);
        $log->setStatus(LogStatus::SUCCESS);
        $log->setErrorCode(null);
        $log->setErrorMessage(null);
        $log->setResponseJson($this->serializeResult($result));
        $log->setResponseTime($this->dateTime->gmtDate());
        $log->setExecutionTime(round(microtime(true) - $start, 4));
        if ($result->getOrderId()) {
            $log->setMagentoOrderId((int) $result->getOrderId());
        }
        if ($result->getIncrementId()) {
            $log->setIncrementId((string) $result->getIncrementId());
        }
        $this->safeSave($log);
    }

    /**
     * @param IntegrationLogInterface $log
     * @param ResultInterface         $result
     * @param string                  $errorCode
     * @param string                  $internalMessage
     * @param float                   $start
     * @return void
     */
    private function recordFailure(
        IntegrationLogInterface $log,
        ResultInterface $result,
        string $errorCode,
        string $internalMessage,
        float $start
    ): void {
        $result->setLogId($log->getLogId() !== null ? (int) $log->getLogId() : null);
        $exhausted = $log->getRetryCount() >= $log->getMaxRetryCount();
        $log->setStatus($exhausted ? LogStatus::MANUAL_ACTION_REQUIRED : LogStatus::FAILED);
        $log->setErrorCode($errorCode);
        $log->setErrorMessage($internalMessage);
        $log->setResponseJson($this->serializeResult($result));
        $log->setResponseTime($this->dateTime->gmtDate());
        $log->setExecutionTime(round(microtime(true) - $start, 4));
        $this->safeSave($log);
    }

    /**
     * Build a failure result, echoing back any known identifiers.
     *
     * @param string                  $message
     * @param string                  $errorCode
     * @param array<int|string, mixed> $details
     * @param IntegrationLogInterface  $log
     * @return ResultInterface
     */
    private function failureResult(string $message, string $errorCode, array $details, IntegrationLogInterface $log): ResultInterface
    {
        /** @var ResultInterface $result */
        $result = $this->resultFactory->create();
        $result->setSuccess(false)
            ->setMessage($message)
            ->setErrorCode($errorCode)
            ->setErrors($this->flattenDetails($details));

        if ($log->getExternalOrderId()) {
            $result->setExternalOrderId((string) $log->getExternalOrderId());
        }
        if ($log->getIncrementId()) {
            $result->setIncrementId((string) $log->getIncrementId());
        }
        if ($log->getMagentoOrderId()) {
            $result->setOrderId((int) $log->getMagentoOrderId());
        }

        return $result;
    }

    /**
     * @param array<int|string, mixed> $details
     * @return string[]
     */
    private function flattenDetails(array $details): array
    {
        $errors = [];
        foreach ($details as $key => $value) {
            $prefix = is_string($key) ? $key . ': ' : '';
            if (is_array($value)) {
                $errors[] = $prefix . implode(', ', array_map('strval', $value));
            } else {
                $errors[] = $prefix . (string) $value;
            }
        }

        return $errors;
    }

    /**
     * @param ResultInterface $result
     * @return string
     */
    private function serializeResult(ResultInterface $result): string
    {
        try {
            return $this->json->serialize(
                $this->dataObjectProcessor->buildOutputDataArray($result, ResultInterface::class)
            );
        } catch (\Throwable $e) {
            return $this->json->serialize([
                ResultInterface::SUCCESS => $result->getSuccess(),
                ResultInterface::MESSAGE => $result->getMessage(),
            ]);
        }
    }

    /**
     * Persist the log, swallowing storage failures so logging never breaks the API.
     *
     * @param IntegrationLogInterface $log
     * @return void
     */
    private function safeSave(IntegrationLogInterface $log): void
    {
        try {
            $this->logRepository->save($log);
        } catch (\Throwable $e) {
            $this->logger->critical('[order_integration] failed to persist integration log: ' . $e->getMessage());
        }
    }
}
