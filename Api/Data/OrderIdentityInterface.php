<?php
/**
 * Eighteentech_OrderIntegration — Shared order identity contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

/**
 * Base contract for any request that targets an existing order. The order may be
 * identified by any one of the three identifiers; resolution precedence is
 * Magento order id -> increment id -> external order id.
 */
interface OrderIdentityInterface
{
    public const ORDER_ID          = 'order_id';
    public const INCREMENT_ID      = 'increment_id';
    public const EXTERNAL_ORDER_ID = 'external_order_id';

    /**
     * Magento order entity id.
     *
     * @return int|null
     */
    public function getOrderId(): ?int;

    /**
     * @param int|null $orderId
     * @return $this
     */
    public function setOrderId(?int $orderId): self;

    /**
     * Magento order increment id.
     *
     * @return string|null
     */
    public function getIncrementId(): ?string;

    /**
     * @param string|null $incrementId
     * @return $this
     */
    public function setIncrementId(?string $incrementId): self;

    /**
     * External (source system) order id.
     *
     * @return string|null
     */
    public function getExternalOrderId(): ?string;

    /**
     * @param string|null $externalOrderId
     * @return $this
     */
    public function setExternalOrderId(?string $externalOrderId): self;
}
