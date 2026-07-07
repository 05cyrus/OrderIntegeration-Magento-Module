<?php
/**
 * Eighteentech_OrderIntegration — Shipment creation service contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api;

use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\Data\ShipmentRequestInterface;

/**
 * Creates a shipment (optionally with tracking) for an existing order.
 * Prevents creating a duplicate shipment for the same external shipment id.
 */
interface ShipmentManagementInterface
{
    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\ShipmentRequestInterface $request
     * @return \Eighteentech\OrderIntegration\Api\Data\ResultInterface
     */
    public function createShipment(ShipmentRequestInterface $request): ResultInterface;
}
