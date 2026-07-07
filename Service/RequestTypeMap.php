<?php
/**
 * Eighteentech_OrderIntegration — api_type to request interface map.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service;

use Eighteentech\OrderIntegration\Api\Data\InvoiceRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\OrderRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\OrderStatusRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\ShipmentRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\TrackingRequestInterface;
use Eighteentech\OrderIntegration\Model\ApiType;

/**
 * Single source of truth mapping each api_type to the request interface used to
 * (de)serialize its payload. Consumed by {@see RequestProcessor} when serializing
 * the request for logging and by the retry dispatcher when rebuilding it.
 */
final class RequestTypeMap
{
    /**
     * @return array<string, string>
     */
    public static function types(): array
    {
        return [
            ApiType::ORDER_CREATE    => OrderRequestInterface::class,
            ApiType::ORDER_STATUS    => OrderStatusRequestInterface::class,
            ApiType::INVOICE_CREATE  => InvoiceRequestInterface::class,
            ApiType::SHIPMENT_CREATE => ShipmentRequestInterface::class,
            ApiType::TRACKING_UPDATE => TrackingRequestInterface::class,
        ];
    }

    /**
     * Resolve the request interface for an api_type, or null when unknown.
     *
     * @param string $apiType
     * @return string|null
     */
    public static function forApiType(string $apiType): ?string
    {
        return self::types()[$apiType] ?? null;
    }

    /**
     * Non-instantiable constant holder.
     */
    private function __construct()
    {
    }
}
