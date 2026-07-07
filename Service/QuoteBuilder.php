<?php
/**
 * Eighteentech_OrderIntegration — Builds a quote and places the order.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service;

use Eighteentech\OrderIntegration\Api\Data\AddressRequestInterface;
use Eighteentech\OrderIntegration\Api\Data\OrderRequestInterface;
use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\DataObjectFactory;
use Magento\Framework\Phrase;
use Magento\Payment\Api\PaymentMethodListInterface;
use Magento\Quote\Api\CartManagementInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\QuoteFactory;
use Magento\Store\Api\Data\StoreInterface;

/**
 * Encapsulates the full quote lifecycle: customer assignment, item addition,
 * address binding, shipping/payment validation, totals collection and submission.
 */
class QuoteBuilder
{
    /**
     * @param QuoteFactory                $quoteFactory
     * @param CartRepositoryInterface     $cartRepository
     * @param CartManagementInterface     $cartManagement
     * @param PaymentMethodListInterface  $paymentMethodList
     * @param DataObjectFactory           $dataObjectFactory
     */
    public function __construct(
        private readonly QuoteFactory $quoteFactory,
        private readonly CartRepositoryInterface $cartRepository,
        private readonly CartManagementInterface $cartManagement,
        private readonly PaymentMethodListInterface $paymentMethodList,
        private readonly DataObjectFactory $dataObjectFactory
    ) {
    }

    /**
     * Build the quote and place the Magento order. Returns the new order id.
     *
     * @param OrderRequestInterface          $request
     * @param StoreInterface                 $store
     * @param CustomerInterface              $customer
     * @param array<string, ProductInterface> $products  Keyed by SKU (already validated).
     * @return int
     * @throws IntegrationException
     */
    public function buildAndPlace(
        OrderRequestInterface $request,
        StoreInterface $store,
        CustomerInterface $customer,
        array $products
    ): int {
        /** @var Quote $quote */
        $quote = $this->quoteFactory->create();
        $quote->setStore($store);
        $quote->setStoreId((int) $store->getId());
        $quote->setCurrency();

        $quote->assignCustomer($customer);
        $quote->setCustomerIsGuest(false);
        $groupId = $request->getCustomerGroupId() ?? (int) $customer->getGroupId();
        $quote->setCustomerGroupId((int) $groupId);

        $this->addItems($quote, $request, $products);

        $customerEmail = (string) $customer->getEmail();
        $this->applyAddress($quote->getBillingAddress(), $request->getBillingAddress(), $customerEmail);

        if (!$quote->isVirtual()) {
            $this->applyShipping($quote, $request, $customerEmail);
        }

        $this->validatePayment((string) $request->getPaymentMethod(), (int) $store->getId());
        $quote->getPayment()->setMethod((string) $request->getPaymentMethod());

        if ($request->getCouponCode() !== null && $request->getCouponCode() !== '') {
            $quote->setCouponCode((string) $request->getCouponCode());
        }

        $quote->collectTotals();

        try {
            $this->cartRepository->save($quote);
            $orderId = $this->cartManagement->placeOrder((int) $quote->getId());
        } catch (IntegrationException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new IntegrationException(
                new Phrase('Failed to place the order: %1', [$e->getMessage()]),
                ErrorCode::QUOTE_ERROR,
                [],
                $e
            );
        }

        return (int) $orderId;
    }

    /**
     * @param Quote                          $quote
     * @param OrderRequestInterface          $request
     * @param array<string, ProductInterface> $products
     * @return void
     * @throws IntegrationException
     */
    private function addItems(Quote $quote, OrderRequestInterface $request, array $products): void
    {
        foreach ($request->getItems() as $item) {
            $sku = trim((string) $item->getSku());
            if (!isset($products[$sku])) {
                continue;
            }
            $product = $products[$sku];
            $buyRequest = $this->dataObjectFactory->create(['data' => ['qty' => (float) $item->getQty()]]);

            $result = $quote->addProduct($product, $buyRequest);
            if (is_string($result)) {
                throw new IntegrationException(
                    new Phrase('SKU "%1" could not be added to the quote: %2', [$sku, $result]),
                    ErrorCode::QUOTE_ERROR
                );
            }

            if ($item->getPrice() !== null) {
                $quoteItem = $quote->getItemByProduct($product);
                if ($quoteItem) {
                    $price = (float) $item->getPrice();
                    $quoteItem->setCustomPrice($price);
                    $quoteItem->setOriginalCustomPrice($price);
                    $quoteItem->getProduct()->setIsSuperMode(true);
                }
            }
        }
    }

    /**
     * @param Quote                 $quote
     * @param OrderRequestInterface $request
     * @param string                $customerEmail
     * @return void
     * @throws IntegrationException
     */
    private function applyShipping(Quote $quote, OrderRequestInterface $request, string $customerEmail): void
    {
        $shippingData = $request->getShippingAddress();
        if ($shippingData === null) {
            throw new IntegrationException(
                new Phrase('A shipping address is required for a physical order.'),
                ErrorCode::INVALID_PAYLOAD
            );
        }

        $shippingMethod = (string) $request->getShippingMethod();
        if ($shippingMethod === '') {
            throw new IntegrationException(
                new Phrase('A shipping method is required for a physical order.'),
                ErrorCode::INVALID_SHIPPING_METHOD
            );
        }

        $shippingAddress = $quote->getShippingAddress();
        $this->applyAddress($shippingAddress, $shippingData, $customerEmail);
        $shippingAddress->setCollectShippingRates(true);
        $shippingAddress->collectShippingRates();

        if (!$shippingAddress->getShippingRateByCode($shippingMethod)) {
            $available = [];
            foreach ($shippingAddress->getAllShippingRates() as $rate) {
                $available[] = (string) $rate->getCode();
            }
            throw new IntegrationException(
                new Phrase('Shipping method "%1" is not available.', [$shippingMethod]),
                ErrorCode::INVALID_SHIPPING_METHOD,
                ['available_methods' => $available]
            );
        }

        $shippingAddress->setShippingMethod($shippingMethod);
    }

    /**
     * @param string $paymentMethod
     * @param int    $storeId
     * @return void
     * @throws IntegrationException
     */
    private function validatePayment(string $paymentMethod, int $storeId): void
    {
        if ($paymentMethod === '') {
            throw new IntegrationException(
                new Phrase('A payment method is required.'),
                ErrorCode::INVALID_PAYMENT_METHOD
            );
        }

        $codes = [];
        foreach ($this->paymentMethodList->getActiveList($storeId) as $method) {
            $codes[] = (string) $method->getCode();
        }

        if (!in_array($paymentMethod, $codes, true)) {
            throw new IntegrationException(
                new Phrase('Payment method "%1" is not active for this store.', [$paymentMethod]),
                ErrorCode::INVALID_PAYMENT_METHOD,
                ['available_methods' => $codes]
            );
        }
    }

    /**
     * Map an address payload onto a quote address.
     *
     * @param \Magento\Quote\Model\Quote\Address $address
     * @param AddressRequestInterface            $data
     * @param string                             $fallbackEmail
     * @return void
     */
    private function applyAddress($address, AddressRequestInterface $data, string $fallbackEmail): void
    {
        $email = $data->getEmail() !== null && $data->getEmail() !== '' ? (string) $data->getEmail() : $fallbackEmail;

        $payload = [
            'firstname'  => (string) $data->getFirstname(),
            'lastname'   => (string) $data->getLastname(),
            'company'    => $data->getCompany(),
            'street'     => $data->getStreet(),
            'city'       => (string) $data->getCity(),
            'postcode'   => (string) $data->getPostcode(),
            'country_id' => (string) $data->getCountryId(),
            'telephone'  => (string) $data->getTelephone(),
            'email'      => $email,
            'vat_id'     => $data->getVatId(),
            'save_in_address_book' => 0,
        ];

        if ($data->getRegionId() !== null) {
            $payload['region_id'] = (int) $data->getRegionId();
        }
        if ($data->getRegion() !== null && $data->getRegion() !== '') {
            $payload['region'] = (string) $data->getRegion();
        }

        $address->addData($payload);
    }
}
