<?php
/**
 * Eighteentech_OrderIntegration — Order creation request contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

/**
 * Full payload for {@see \Eighteentech\OrderIntegration\Api\OrderManagementInterface::createOrder()}.
 */
interface OrderRequestInterface
{
    public const EXTERNAL_ORDER_ID = 'external_order_id';
    public const STORE_ID          = 'store_id';
    public const STORE_CODE        = 'store_code';
    public const WEBSITE_ID        = 'website_id';
    public const CUSTOMER_GROUP_ID = 'customer_group_id';
    public const CUSTOMER          = 'customer';
    public const BILLING_ADDRESS   = 'billing_address';
    public const SHIPPING_ADDRESS  = 'shipping_address';
    public const ITEMS             = 'items';
    public const SHIPPING_METHOD   = 'shipping_method';
    public const PAYMENT_METHOD    = 'payment_method';
    public const COUPON_CODE       = 'coupon_code';
    public const ORDER_COMMENT     = 'order_comment';
    public const SEND_EMAIL        = 'send_email';
    public const MAX_RETRY_COUNT   = 'max_retry_count';
    public const METADATA          = 'metadata';

    /**
     * Idempotency key from the source system. Required.
     *
     * @return string
     */
    public function getExternalOrderId(): string;

    /**
     * @param string $externalOrderId
     * @return $this
     */
    public function setExternalOrderId(string $externalOrderId): self;

    /**
     * Target store id. Optional when {@see getStoreCode()} is provided.
     *
     * @return int|null
     */
    public function getStoreId(): ?int;

    /**
     * @param int|null $storeId
     * @return $this
     */
    public function setStoreId(?int $storeId): self;

    /**
     * Target store code. Optional when {@see getStoreId()} is provided.
     *
     * @return string|null
     */
    public function getStoreCode(): ?string;

    /**
     * @param string|null $storeCode
     * @return $this
     */
    public function setStoreCode(?string $storeCode): self;

    /**
     * Optional explicit website id (defaults to the store's website).
     *
     * @return int|null
     */
    public function getWebsiteId(): ?int;

    /**
     * @param int|null $websiteId
     * @return $this
     */
    public function setWebsiteId(?int $websiteId): self;

    /**
     * Customer group id to apply to the order / new customer.
     *
     * @return int|null
     */
    public function getCustomerGroupId(): ?int;

    /**
     * @param int|null $customerGroupId
     * @return $this
     */
    public function setCustomerGroupId(?int $customerGroupId): self;

    /**
     * Required in practice; nullable so a missing object yields a descriptive
     * validation error rather than a type error.
     *
     * @return \Eighteentech\OrderIntegration\Api\Data\CustomerRequestInterface|null
     */
    public function getCustomer(): ?CustomerRequestInterface;

    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\CustomerRequestInterface $customer
     * @return $this
     */
    public function setCustomer(CustomerRequestInterface $customer): self;

    /**
     * Required in practice; nullable so a missing object yields a descriptive
     * validation error rather than a type error.
     *
     * @return \Eighteentech\OrderIntegration\Api\Data\AddressRequestInterface|null
     */
    public function getBillingAddress(): ?AddressRequestInterface;

    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\AddressRequestInterface $billingAddress
     * @return $this
     */
    public function setBillingAddress(AddressRequestInterface $billingAddress): self;

    /**
     * Shipping address. Null is allowed only for fully virtual orders.
     *
     * @return \Eighteentech\OrderIntegration\Api\Data\AddressRequestInterface|null
     */
    public function getShippingAddress(): ?AddressRequestInterface;

    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\AddressRequestInterface|null $shippingAddress
     * @return $this
     */
    public function setShippingAddress(?AddressRequestInterface $shippingAddress): self;

    /**
     * @return \Eighteentech\OrderIntegration\Api\Data\OrderItemRequestInterface[]
     */
    public function getItems(): array;

    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\OrderItemRequestInterface[] $items
     * @return $this
     */
    public function setItems(array $items): self;

    /**
     * Shipping method code (e.g. "flatrate_flatrate"). Optional for virtual orders.
     *
     * @return string|null
     */
    public function getShippingMethod(): ?string;

    /**
     * @param string|null $shippingMethod
     * @return $this
     */
    public function setShippingMethod(?string $shippingMethod): self;

    /**
     * Payment method code (e.g. "checkmo").
     *
     * @return string
     */
    public function getPaymentMethod(): string;

    /**
     * @param string $paymentMethod
     * @return $this
     */
    public function setPaymentMethod(string $paymentMethod): self;

    /**
     * @return string|null
     */
    public function getCouponCode(): ?string;

    /**
     * @param string|null $couponCode
     * @return $this
     */
    public function setCouponCode(?string $couponCode): self;

    /**
     * @return string|null
     */
    public function getOrderComment(): ?string;

    /**
     * @param string|null $orderComment
     * @return $this
     */
    public function setOrderComment(?string $orderComment): self;

    /**
     * Whether to send the Magento order confirmation email.
     *
     * @return bool
     */
    public function getSendEmail(): bool;

    /**
     * @param bool $sendEmail
     * @return $this
     */
    public function setSendEmail(bool $sendEmail): self;

    /**
     * Optional per-request override of the maximum automatic retry count.
     *
     * @return int|null
     */
    public function getMaxRetryCount(): ?int;

    /**
     * @param int|null $maxRetryCount
     * @return $this
     */
    public function setMaxRetryCount(?int $maxRetryCount): self;

    /**
     * Arbitrary additional metadata, stored with the log and echoed back.
     *
     * @return string[]
     */
    public function getMetadata(): array;

    /**
     * @param string[] $metadata
     * @return $this
     */
    public function setMetadata(array $metadata): self;
}
