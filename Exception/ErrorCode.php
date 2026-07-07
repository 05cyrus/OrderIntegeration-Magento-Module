<?php
/**
 * Eighteentech_OrderIntegration — Machine-readable error codes.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Exception;

/**
 * Stable error codes returned to API consumers (never localized, safe to switch on).
 */
final class ErrorCode
{
    public const INVALID_PAYLOAD            = 'INVALID_PAYLOAD';
    public const MODULE_DISABLED            = 'MODULE_DISABLED';
    public const CUSTOMER_NOT_FOUND         = 'CUSTOMER_NOT_FOUND';
    public const CUSTOMER_CREATION_FAILED   = 'CUSTOMER_CREATION_FAILED';
    public const PRODUCT_NOT_FOUND          = 'PRODUCT_NOT_FOUND';
    public const PRODUCT_DISABLED           = 'PRODUCT_DISABLED';
    public const PRODUCT_NOT_IN_WEBSITE     = 'PRODUCT_NOT_IN_WEBSITE';
    public const PRODUCT_NOT_SALEABLE       = 'PRODUCT_NOT_SALEABLE';
    public const OUT_OF_STOCK               = 'OUT_OF_STOCK';
    public const INSUFFICIENT_QTY           = 'INSUFFICIENT_QTY';
    public const INVALID_SHIPPING_METHOD    = 'INVALID_SHIPPING_METHOD';
    public const INVALID_PAYMENT_METHOD     = 'INVALID_PAYMENT_METHOD';
    public const INVALID_COUPON             = 'INVALID_COUPON';
    public const DUPLICATE_EXTERNAL_ORDER   = 'DUPLICATE_EXTERNAL_ORDER_ID';
    public const CONCURRENT_REQUEST         = 'CONCURRENT_REQUEST';
    public const ORDER_NOT_FOUND            = 'ORDER_NOT_FOUND';
    public const ORDER_IDENTIFIER_MISSING   = 'ORDER_IDENTIFIER_MISSING';
    public const DUPLICATE_INVOICE          = 'DUPLICATE_INVOICE';
    public const CANNOT_INVOICE             = 'CANNOT_INVOICE';
    public const DUPLICATE_SHIPMENT         = 'DUPLICATE_SHIPMENT';
    public const CANNOT_SHIP                = 'CANNOT_SHIP';
    public const INVALID_TRACKING_DATA      = 'INVALID_TRACKING_DATA';
    public const INVALID_STATUS             = 'INVALID_STATUS';
    public const QUOTE_ERROR                = 'QUOTE_ERROR';
    public const RETRY_NOT_ALLOWED          = 'RETRY_NOT_ALLOWED';
    public const RETRY_LIMIT_REACHED        = 'RETRY_LIMIT_REACHED';
    public const INTERNAL_ERROR             = 'INTERNAL_ERROR';

    /**
     * Non-instantiable constant holder.
     */
    private function __construct()
    {
    }
}
