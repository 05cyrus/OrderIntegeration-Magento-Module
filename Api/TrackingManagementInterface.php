<?php
/**
 * Eighteentech_OrderIntegration — Tracking update service contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api;

use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\Data\TrackingRequestInterface;

/**
 * Adds or updates a shipment tracking number (AWB) without creating duplicates.
 */
interface TrackingManagementInterface
{
    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\TrackingRequestInterface $request
     * @return \Eighteentech\OrderIntegration\Api\Data\ResultInterface
     */
    public function updateTracking(TrackingRequestInterface $request): ResultInterface;
}
