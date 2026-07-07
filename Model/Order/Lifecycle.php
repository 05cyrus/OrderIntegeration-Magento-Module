<?php
/**
 * Eighteentech_OrderIntegration — Order lifecycle mapping.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Order;

use Magento\Sales\Model\Order;

/**
 * Single source of truth that maps the external system's lifecycle keys onto
 * Magento order {state, status}. Consumed both by {@see \Eighteentech\OrderIntegration\Service\StatusMapper}
 * (to apply the transition) and by the {@see \Eighteentech\OrderIntegration\Setup\Patch\Data\AddOrderStatuses}
 * data patch (to register the custom statuses listed in {@see self::customStatuses()}).
 *
 * Keys are normalized to lower_snake_case; the mapper normalizes incoming values
 * (e.g. "Out for Delivery" -> "out_for_delivery") before lookup.
 */
final class Lifecycle
{
    public const PENDING          = 'pending';
    public const CONFIRMED        = 'confirmed';
    public const PROCESSING       = 'processing';
    public const INVOICE_CREATED  = 'invoice_created';
    public const PACKED           = 'packed';
    public const READY_TO_SHIP    = 'ready_to_ship';
    public const SHIPMENT_CREATED = 'shipment_created';
    public const DISPATCHED       = 'dispatched';
    public const IN_TRANSIT       = 'in_transit';
    public const OUT_FOR_DELIVERY = 'out_for_delivery';
    public const DELIVERED        = 'delivered';
    public const CANCELLED        = 'cancelled';
    public const RETURNED         = 'returned';
    public const REFUNDED         = 'refunded';
    public const TRACKING_UPDATED = 'tracking_updated';

    /**
     * external key => [state, status, label].
     *
     * `state` null means "do not change the order state" (only add a comment and,
     * where a status is given and belongs to the current state, update the status).
     *
     * @return array<string, array{state: ?string, status: ?string, label: string}>
     */
    public static function map(): array
    {
        return [
            self::PENDING          => ['state' => Order::STATE_NEW,        'status' => 'pending',          'label' => 'Pending'],
            self::CONFIRMED        => ['state' => Order::STATE_PROCESSING, 'status' => 'confirmed',        'label' => 'Confirmed'],
            self::PROCESSING       => ['state' => Order::STATE_PROCESSING, 'status' => 'processing',       'label' => 'Processing'],
            self::INVOICE_CREATED  => ['state' => Order::STATE_PROCESSING, 'status' => 'processing',       'label' => 'Invoice Created'],
            self::PACKED           => ['state' => Order::STATE_PROCESSING, 'status' => 'packed',           'label' => 'Packed'],
            self::READY_TO_SHIP    => ['state' => Order::STATE_PROCESSING, 'status' => 'ready_to_ship',    'label' => 'Ready to Ship'],
            self::SHIPMENT_CREATED => ['state' => Order::STATE_PROCESSING, 'status' => 'processing',       'label' => 'Shipment Created'],
            self::DISPATCHED       => ['state' => Order::STATE_PROCESSING, 'status' => 'dispatched',       'label' => 'Dispatched'],
            self::IN_TRANSIT       => ['state' => Order::STATE_PROCESSING, 'status' => 'in_transit',       'label' => 'In Transit'],
            self::OUT_FOR_DELIVERY => ['state' => Order::STATE_PROCESSING, 'status' => 'out_for_delivery', 'label' => 'Out for Delivery'],
            self::DELIVERED        => ['state' => Order::STATE_COMPLETE,   'status' => 'delivered',        'label' => 'Delivered'],
            self::CANCELLED        => ['state' => Order::STATE_CANCELED,   'status' => 'canceled',         'label' => 'Cancelled'],
            self::RETURNED         => ['state' => Order::STATE_PROCESSING, 'status' => 'returned',         'label' => 'Returned'],
            self::REFUNDED         => ['state' => Order::STATE_CLOSED,     'status' => 'closed',           'label' => 'Refunded'],
            self::TRACKING_UPDATED => ['state' => null,                   'status' => null,               'label' => 'Tracking Updated'],
        ];
    }

    /**
     * Custom statuses that must be registered (status code does not ship with
     * Magento) and assigned to the given state by the data patch.
     *
     * @return array<int, array{code: string, label: string, state: string}>
     */
    public static function customStatuses(): array
    {
        return [
            ['code' => 'confirmed',        'label' => 'Confirmed',        'state' => Order::STATE_PROCESSING],
            ['code' => 'packed',           'label' => 'Packed',           'state' => Order::STATE_PROCESSING],
            ['code' => 'ready_to_ship',    'label' => 'Ready to Ship',    'state' => Order::STATE_PROCESSING],
            ['code' => 'dispatched',       'label' => 'Dispatched',       'state' => Order::STATE_PROCESSING],
            ['code' => 'in_transit',       'label' => 'In Transit',       'state' => Order::STATE_PROCESSING],
            ['code' => 'out_for_delivery', 'label' => 'Out for Delivery', 'state' => Order::STATE_PROCESSING],
            ['code' => 'returned',         'label' => 'Returned',         'state' => Order::STATE_PROCESSING],
            ['code' => 'delivered',        'label' => 'Delivered',        'state' => Order::STATE_COMPLETE],
        ];
    }

    /**
     * Normalize an arbitrary external status string to a canonical lifecycle key.
     */
    public static function normalize(string $status): string
    {
        $key = strtolower(trim($status));
        $key = (string) preg_replace('/[\s\-]+/', '_', $key);

        return $key;
    }

    /**
     * Resolve the mapping entry for an external status, or null when unknown.
     *
     * @return array{state: ?string, status: ?string, label: string}|null
     */
    public static function resolve(string $status): ?array
    {
        return self::map()[self::normalize($status)] ?? null;
    }

    /**
     * Non-instantiable constant holder.
     */
    private function __construct()
    {
    }
}
