<?php
/**
 * Eighteentech_OrderIntegration — Rebuilds a typed request from a log row.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service\Retry;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Eighteentech\OrderIntegration\Service\RequestTypeMap;
use Magento\Framework\Phrase;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\Webapi\ServiceInputProcessor;

/**
 * Reconstructs the original typed request DTO from a log's stored request JSON,
 * using the same input processor the REST framework uses, so a re-push replays
 * the exact original payload.
 */
class RetryDispatcher
{
    /**
     * @param ServiceInputProcessor $serviceInputProcessor
     * @param Json                  $json
     */
    public function __construct(
        private readonly ServiceInputProcessor $serviceInputProcessor,
        private readonly Json $json
    ) {
    }

    /**
     * @param IntegrationLogInterface $log
     * @return object
     * @throws IntegrationException
     */
    public function rebuild(IntegrationLogInterface $log): object
    {
        $type = RequestTypeMap::forApiType($log->getApiType());
        if ($type === null) {
            throw new IntegrationException(
                new Phrase('Cannot retry: unknown api type "%1".', [$log->getApiType()]),
                ErrorCode::INTERNAL_ERROR
            );
        }

        $raw = (string) $log->getRequestJson();
        if (trim($raw) === '') {
            throw new IntegrationException(
                new Phrase('Cannot retry: the original request payload is missing.'),
                ErrorCode::INVALID_PAYLOAD
            );
        }

        try {
            $data = $this->json->unserialize($raw);
            if (!is_array($data)) {
                throw new \InvalidArgumentException('Decoded payload is not an object.');
            }
            // The raw REST body wraps the single service argument under its parameter
            // name ("request"). The input processor expects the unwrapped object, so
            // unwrap it when present. The DTO-serialized fallback has no wrapper.
            if (isset($data['request']) && is_array($data['request'])) {
                $data = $data['request'];
            }
            return $this->serviceInputProcessor->convertValue($data, $type);
        } catch (\Throwable $e) {
            throw new IntegrationException(
                new Phrase('Cannot retry: the stored request payload could not be rebuilt (%1).', [$e->getMessage()]),
                ErrorCode::INVALID_PAYLOAD,
                [],
                $e instanceof \Exception ? $e : null
            );
        }
    }
}
