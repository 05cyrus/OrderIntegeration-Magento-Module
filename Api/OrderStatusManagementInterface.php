<?php
/**
 * Eighteentech_OrderIntegration — Order status update service contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api;

use Eighteentech\OrderIntegration\Api\Data\OrderStatusRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;

/**
 * Applies a lifecycle status transition to an existing order and records an
 * order history comment. Document creation (invoice/shipment/tracking) is handled
 * by the dedicated endpoints.
 */
interface OrderStatusManagementInterface
{
    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\OrderStatusRequestInterface $request
     * @return \Eighteentech\OrderIntegration\Api\Data\ResultInterface
     */
    public function updateStatus(OrderStatusRequestInterface $request): ResultInterface;
}
