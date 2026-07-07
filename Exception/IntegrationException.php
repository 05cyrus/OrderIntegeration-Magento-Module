<?php
/**
 * Eighteentech_OrderIntegration — Domain exception carrying a stable error code.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Exception;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;

/**
 * Thrown by the integration services for all *expected* (business) failures.
 *
 * Carries a machine-readable {@see ErrorCode} plus optional structured validation
 * details, so the API layer can build a safe, descriptive response without ever
 * exposing a PHP stack trace.
 */
class IntegrationException extends LocalizedException
{
    /**
     * @var string
     */
    private $errorCode;

    /**
     * @var array<int|string, mixed>
     */
    private $details;

    /**
     * @param Phrase                    $phrase    Human-readable, translatable message.
     * @param string                    $errorCode One of {@see ErrorCode}.
     * @param array<int|string, mixed>  $details   Optional structured validation details.
     * @param \Exception|null           $cause     Original exception, kept for logging only.
     */
    public function __construct(
        Phrase $phrase,
        string $errorCode = ErrorCode::INTERNAL_ERROR,
        array $details = [],
        ?\Exception $cause = null
    ) {
        parent::__construct($phrase, $cause);
        $this->errorCode = $errorCode;
        $this->details = $details;
    }

    /**
     * @return string
     */
    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    /**
     * @return array<int|string, mixed>
     */
    public function getDetails(): array
    {
        return $this->details;
    }
}
