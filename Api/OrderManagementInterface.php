<?php
/**
 * Eighteentech_OrderIntegration — Order creation service contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api;

use Eighteentech\OrderIntegration\Api\Data\OrderRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;

/**
 * Creates Magento orders from an external system payload.
 *
 * Idempotent: a repeated request carrying an already-processed external order id
 * returns the existing order rather than creating a duplicate.
 */
interface OrderManagementInterface
{
    /**
     * Create (or return an already-created) Magento order.
     *
     * @param \Eighteentech\OrderIntegration\Api\Data\OrderRequestInterface $request
     * @return \Eighteentech\OrderIntegration\Api\Data\ResultInterface
     */
    public function createOrder(OrderRequestInterface $request): ResultInterface;
}
