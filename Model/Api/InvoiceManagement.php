<?php
/**
 * Eighteentech_OrderIntegration — Invoice creation API facade.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Api;

use Eighteentech\OrderIntegration\Api\Data\InvoiceRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;
use Eighteentech\OrderIntegration\Api\InvoiceManagementInterface;
use Eighteentech\OrderIntegration\Model\ApiType;
use Eighteentech\OrderIntegration\Service\RequestProcessor;

/**
 * @inheritDoc
 */
class InvoiceManagement implements InvoiceManagementInterface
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
    public function createInvoice(InvoiceRequestInterface $request): ResultInterface
    {
        return $this->processor->process(ApiType::INVOICE_CREATE, $request);
    }
}
