<?php
/**
 * Eighteentech_OrderIntegration — Order creation request implementation.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Data;

use Eighteentech\OrderIntegration\Api\Data\AddressRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\CustomerRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\OrderRequestInterface;

/**
 * @inheritDoc
 */
class OrderRequest implements OrderRequestInterface
{
    /** @var string */
    private $externalOrderId = '';

    /** @var int|null */
    private $storeId;

    /** @var string|null */
    private $storeCode;

    /** @var int|null */
    private $websiteId;

    /** @var int|null */
    private $customerGroupId;

    /** @var \Eighteentech\OrderIntegration\Api\Data\CustomerRequestInterface|null */
    private $customer;

    /** @var \Eighteentech\OrderIntegration\Api\Data\AddressRequestInterface|null */
    private $billingAddress;

    /** @var \Eighteentech\OrderIntegration\Api\Data\AddressRequestInterface|null */
    private $shippingAddress;

    /** @var \Eighteentech\OrderIntegration\Api\Data\OrderItemRequestInterface[] */
    private $items = [];

    /** @var string|null */
    private $shippingMethod;

    /** @var string */
    private $paymentMethod = '';

    /** @var string|null */
    private $couponCode;

    /** @var string|null */
    private $orderComment;

    /** @var bool */
    private $sendEmail = false;

    /** @var int|null */
    private $maxRetryCount;

    /** @var string[] */
    private $metadata = [];

    /**
     * @inheritDoc
     */
    public function getExternalOrderId(): string
    {
        return $this->externalOrderId;
    }

    /**
     * @inheritDoc
     */
    public function setExternalOrderId(string $externalOrderId): OrderRequestInterface
    {
        $this->externalOrderId = $externalOrderId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getStoreId(): ?int
    {
        return $this->storeId;
    }

    /**
     * @inheritDoc
     */
    public function setStoreId(?int $storeId): OrderRequestInterface
    {
        $this->storeId = $storeId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getStoreCode(): ?string
    {
        return $this->storeCode;
    }

    /**
     * @inheritDoc
     */
    public function setStoreCode(?string $storeCode): OrderRequestInterface
    {
        $this->storeCode = $storeCode;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getWebsiteId(): ?int
    {
        return $this->websiteId;
    }

    /**
     * @inheritDoc
     */
    public function setWebsiteId(?int $websiteId): OrderRequestInterface
    {
        $this->websiteId = $websiteId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getCustomerGroupId(): ?int
    {
        return $this->customerGroupId;
    }

    /**
     * @inheritDoc
     */
    public function setCustomerGroupId(?int $customerGroupId): OrderRequestInterface
    {
        $this->customerGroupId = $customerGroupId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getCustomer(): ?CustomerRequestInterface
    {
        return $this->customer;
    }

    /**
     * @inheritDoc
     */
    public function setCustomer(CustomerRequestInterface $customer): OrderRequestInterface
    {
        $this->customer = $customer;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getBillingAddress(): ?AddressRequestInterface
    {
        return $this->billingAddress;
    }

    /**
     * @inheritDoc
     */
    public function setBillingAddress(AddressRequestInterface $billingAddress): OrderRequestInterface
    {
        $this->billingAddress = $billingAddress;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getShippingAddress(): ?AddressRequestInterface
    {
        return $this->shippingAddress;
    }

    /**
     * @inheritDoc
     */
    public function setShippingAddress(?AddressRequestInterface $shippingAddress): OrderRequestInterface
    {
        $this->shippingAddress = $shippingAddress;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * @inheritDoc
     */
    public function setItems(array $items): OrderRequestInterface
    {
        $this->items = array_values($items);
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getShippingMethod(): ?string
    {
        return $this->shippingMethod;
    }

    /**
     * @inheritDoc
     */
    public function setShippingMethod(?string $shippingMethod): OrderRequestInterface
    {
        $this->shippingMethod = $shippingMethod;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getPaymentMethod(): string
    {
        return $this->paymentMethod;
    }

    /**
     * @inheritDoc
     */
    public function setPaymentMethod(string $paymentMethod): OrderRequestInterface
    {
        $this->paymentMethod = $paymentMethod;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getCouponCode(): ?string
    {
        return $this->couponCode;
    }

    /**
     * @inheritDoc
     */
    public function setCouponCode(?string $couponCode): OrderRequestInterface
    {
        $this->couponCode = $couponCode;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getOrderComment(): ?string
    {
        return $this->orderComment;
    }

    /**
     * @inheritDoc
     */
    public function setOrderComment(?string $orderComment): OrderRequestInterface
    {
        $this->orderComment = $orderComment;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getSendEmail(): bool
    {
        return $this->sendEmail;
    }

    /**
     * @inheritDoc
     */
    public function setSendEmail(bool $sendEmail): OrderRequestInterface
    {
        $this->sendEmail = $sendEmail;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getMaxRetryCount(): ?int
    {
        return $this->maxRetryCount;
    }

    /**
     * @inheritDoc
     */
    public function setMaxRetryCount(?int $maxRetryCount): OrderRequestInterface
    {
        $this->maxRetryCount = $maxRetryCount;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getMetadata(): array
    {
        return $this->metadata;
    }

    /**
     * @inheritDoc
     */
    public function setMetadata(array $metadata): OrderRequestInterface
    {
        $this->metadata = $metadata;
        return $this;
    }
}
