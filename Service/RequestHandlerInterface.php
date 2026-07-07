<?php
/**
 * Eighteentech_OrderIntegration — Internal request handler contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;

/**
 * Business logic for a single API type, decoupled from logging/retry concerns.
 *
 * Implementations are invoked by {@see RequestProcessor} both on the live request
 * path and on the retry path, so they MUST be side-effect-idempotent with respect
 * to the external identifiers they carry.
 */
interface RequestHandlerInterface
{
    /**
     * Execute the business logic. May enrich the log with resolved identifiers.
     *
     * @param object                  $request The typed request DTO for this api type.
     * @param IntegrationLogInterface  $log     The (already persisted) log row.
     * @return ResultInterface
     * @throws \Eighteentech\OrderIntegration\Exception\IntegrationException
     */
    public function handle(object $request, IntegrationLogInterface $log): ResultInterface;
}
