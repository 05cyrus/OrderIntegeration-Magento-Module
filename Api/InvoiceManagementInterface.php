<?php
/**
 * Eighteentech_OrderIntegration — Invoice creation service contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api;

use Eighteentech\OrderIntegration\Api\Data\InvoiceRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\ResultInterface;

/**
 * Creates an invoice for an existing order. Prevents duplicate invoicing.
 */
interface InvoiceManagementInterface
{
    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\InvoiceRequestInterface $request
     * @return \Eighteentech\OrderIntegration\Api\Data\ResultInterface
     */
    public function createInvoice(InvoiceRequestInterface $request): ResultInterface;
}
