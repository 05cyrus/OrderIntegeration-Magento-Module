<?php
/**
 * Eighteentech_OrderIntegration — Order status update API facade.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Api;

use Eighteentech\OrderIntegration\Api\Data\OrderStatusRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\OrderStatusManagementInterface;
use Eighteentech\OrderIntegration\Model\ApiType;
use Eighteentech\OrderIntegration\Service\RequestProcessor;

/**
 * @inheritDoc
 */
class OrderStatusManagement implements OrderStatusManagementInterface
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
    public function updateStatus(OrderStatusRequestInterface $request): ResultInterface
    {
        return $this->processor->process(ApiType::ORDER_STATUS, $request);
    }
}
