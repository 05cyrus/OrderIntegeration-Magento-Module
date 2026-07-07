<?php
/**
 * Eighteentech_OrderIntegration — Maps request SKUs/qtys to order item ids.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service;

use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Magento\Framework\Phrase;
use Magento\Sales\Model\Order;

/**
 * Converts request line items (SKU + qty) into the [order_item_id => qty] map
 * required by invoice/shipment preparation. An empty input yields an empty map,
 * which Magento treats as "the full remaining quantity".
 */
class OrderItemMapper
{
    /**
     * @param Order                       $order
     * @param array<int, object>          $requestItems Each exposing getSku():string and getQty():float.
     * @return array<int, float>
     * @throws IntegrationException
     */
    public function map(Order $order, array $requestItems): array
    {
        if (!$requestItems) {
            return [];
        }

        $bySku = [];
        foreach ($order->getAllItems() as $orderItem) {
            $bySku[(string) $orderItem->getSku()] = $orderItem;
        }

        $qtys = [];
        foreach ($requestItems as $requestItem) {
            $sku = trim((string) $requestItem->getSku());
            $qty = (float) $requestItem->getQty();

            if ($sku === '' || $qty <= 0) {
                throw new IntegrationException(
                    new Phrase('Each item must include a SKU and a positive quantity.'),
                    ErrorCode::INVALID_PAYLOAD
                );
            }
            if (!isset($bySku[$sku])) {
                throw new IntegrationException(
                    new Phrase('SKU "%1" is not part of this order.', [$sku]),
                    ErrorCode::INVALID_PAYLOAD
                );
            }

            $qtys[(int) $bySku[$sku]->getId()] = $qty;
        }

        return $qtys;
    }

    /**
     * Build the [order_item_id => qty] map for a shipment.
     *
     * When the request supplies items, map those; otherwise ship every remaining
     * shippable (non-virtual, qty_to_ship > 0) item. The full map is built
     * EXPLICITLY on purpose: Magento's ShipmentFactory does NOT auto-populate items
     * when given an empty array — it produces an empty shipment.
     *
     * @param Order              $order
     * @param array<int, object> $requestItems
     * @return array<int, float>
     * @throws IntegrationException
     */
    public function shipmentQtys(Order $order, array $requestItems): array
    {
        if ($requestItems) {
            return $this->map($order, $requestItems);
        }

        $qtys = [];
        foreach ($order->getAllItems() as $orderItem) {
            if ($orderItem->getIsVirtual()) {
                continue;
            }
            $toShip = (float) $orderItem->getQtyToShip();
            if ($toShip > 0) {
                $qtys[(int) $orderItem->getId()] = $toShip;
            }
        }

        return $qtys;
    }
}
