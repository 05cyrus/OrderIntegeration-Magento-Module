<?php
/**
 * Eighteentech_OrderIntegration — Shipment creation API facade.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Api;

use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\Data\ShipmentRequestInterface;
use Eighteentech\OrderIntegration\Api\ShipmentManagementInterface;
use Eighteentech\OrderIntegration\Model\ApiType;
use Eighteentech\OrderIntegration\Service\RequestProcessor;

/**
 * @inheritDoc
 */
class ShipmentManagement implements ShipmentManagementInterface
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
    public function createShipment(ShipmentRequestInterface $request): ResultInterface
    {
        return $this->processor->process(ApiType::SHIPMENT_CREATE, $request);
    }
}
