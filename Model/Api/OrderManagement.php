<?php
/**
 * Eighteentech_OrderIntegration — Order creation API facade.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Api;

use Eighteentech\OrderIntegration\Api\Data\OrderRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\OrderManagementInterface;
use Eighteentech\OrderIntegration\Model\ApiType;
use Eighteentech\OrderIntegration\Service\RequestProcessor;

/**
 * @inheritDoc
 */
class OrderManagement implements OrderManagementInterface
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
    public function createOrder(OrderRequestInterface $request): ResultInterface
    {
        return $this->processor->process(ApiType::ORDER_CREATE, $request);
    }
}
