<?php
/**
 * Eighteentech_OrderIntegration — API type registry.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model;

/**
 * Canonical identifiers for each integration endpoint. Stored verbatim in the
 * `api_type` column and used by the retry dispatcher to route a re-push to the
 * correct service.
 */
final class ApiType
{
    public const ORDER_CREATE     = 'order_create';
    public const ORDER_STATUS     = 'order_status';
    public const INVOICE_CREATE   = 'invoice_create';
    public const SHIPMENT_CREATE  = 'shipment_create';
    public const TRACKING_UPDATE  = 'tracking_update';

    /**
     * Human-readable labels keyed by api_type.
     *
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::ORDER_CREATE    => 'Order Creation',
            self::ORDER_STATUS    => 'Order Status Update',
            self::INVOICE_CREATE  => 'Invoice Creation',
            self::SHIPMENT_CREATE => 'Shipment Creation',
            self::TRACKING_UPDATE => 'Tracking Update',
        ];
    }

    /**
     * All known api_type values.
     *
     * @return string[]
     */
    public static function all(): array
    {
        return array_keys(self::labels());
    }

    /**
     * Non-instantiable constant holder.
     */
    private function __construct()
    {
    }
}
