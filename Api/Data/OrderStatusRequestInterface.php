<?php
/**
 * Eighteentech_OrderIntegration — Order status update request contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

/**
 * Payload for {@see \Eighteentech\OrderIntegration\Api\OrderStatusManagementInterface::updateStatus()}.
 */
interface OrderStatusRequestInterface extends OrderIdentityInterface
{
    public const STATUS             = 'status';
    public const COMMENT            = 'comment';
    public const NOTIFY_CUSTOMER    = 'notify_customer';
    public const IS_VISIBLE_ON_FRONT = 'is_visible_on_front';

    /**
     * Lifecycle key, e.g. "packed", "dispatched", "delivered", "cancelled".
     *
     * @return string
     */
    public function getStatus(): string;

    /**
     * @param string $status
     * @return $this
     */
    public function setStatus(string $status): self;

    /**
     * @return string|null
     */
    public function getComment(): ?string;

    /**
     * @param string|null $comment
     * @return $this
     */
    public function setComment(?string $comment): self;

    /**
     * @return bool
     */
    public function getNotifyCustomer(): bool;

    /**
     * @param bool $notifyCustomer
     * @return $this
     */
    public function setNotifyCustomer(bool $notifyCustomer): self;

    /**
     * @return bool
     */
    public function getIsVisibleOnFront(): bool;

    /**
     * @param bool $isVisibleOnFront
     * @return $this
     */
    public function setIsVisibleOnFront(bool $isVisibleOnFront): self;
}
