<?php
/**
 * Eighteentech_OrderIntegration — Tracking update API facade.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Api;

use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\Data\TrackingRequestInterface;
use Eighteentech\OrderIntegration\Api\TrackingManagementInterface;
use Eighteentech\OrderIntegration\Model\ApiType;
use Eighteentech\OrderIntegration\Service\RequestProcessor;

/**
 * @inheritDoc
 */
class TrackingManagement implements TrackingManagementInterface
{
    /**
     * @param RequestProcessor $processor
     */
    public function __construct(
        private readonly RequestProcessor $processor
    ) {
    }

    /**
     * @inheritDoc
     */
    public function updateTracking(TrackingRequestInterface $request): ResultInterface
    {
        return $this->processor->process(ApiType::TRACKING_UPDATE, $request);
    }
}
