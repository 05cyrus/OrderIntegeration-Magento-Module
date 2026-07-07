<?php
/**
 * Eighteentech_OrderIntegration — Product/stock validation.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service;

use Eighteentech\OrderIntegration\Api\Data\OrderItemRequestInterface;
use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\CatalogInventory\Api\StockStateInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Phrase;

/**
 * Validates every requested SKU before order creation:
 * existence, enabled status, website assignment, saleability and stock qty.
 */
class ProductValidator
{
    /**
     * @param ProductRepositoryInterface $productRepository
     * @param StockStateInterface        $stockState
     */
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
        private readonly StockStateInterface $stockState
    ) {
    }

    /**
     * Validate all line items and return the loaded products keyed by SKU.
     *
     * @param OrderItemRequestInterface[] $items
     * @param int                         $websiteId
     * @param int                         $storeId
     * @return array<string, ProductInterface>
     * @throws IntegrationException
     */
    public function validate(array $items, int $websiteId, int $storeId): array
    {
        if (!$items) {
            throw new IntegrationException(
                new Phrase('At least one order item is required.'),
                ErrorCode::INVALID_PAYLOAD
            );
        }

        $products = [];
        $errors = [];
        $primaryCode = ErrorCode::PRODUCT_NOT_FOUND;

        foreach ($items as $item) {
            $sku = trim((string) $item->getSku());
            $qty = (float) $item->getQty();

            if ($sku === '') {
                $errors[] = 'A line item is missing its SKU.';
                $primaryCode = ErrorCode::INVALID_PAYLOAD;
                continue;
            }
            if ($qty <= 0) {
                $errors[] = sprintf('SKU "%s": quantity must be greater than zero.', $sku);
                $primaryCode = ErrorCode::INVALID_PAYLOAD;
                continue;
            }

            try {
                $product = $this->productRepository->get($sku, false, $storeId, true);
            } catch (NoSuchEntityException $e) {
                $errors[] = sprintf('SKU "%s": product does not exist.', $sku);
                $primaryCode = ErrorCode::PRODUCT_NOT_FOUND;
                continue;
            }

            if ((int) $product->getStatus() !== Status::STATUS_ENABLED) {
                $errors[] = sprintf('SKU "%s": product is disabled.', $sku);
                $primaryCode = ErrorCode::PRODUCT_DISABLED;
                continue;
            }

            if (!in_array((string) $websiteId, array_map('strval', (array) $product->getWebsiteIds()), true)) {
                $errors[] = sprintf('SKU "%s": product is not assigned to the target website.', $sku);
                $primaryCode = ErrorCode::PRODUCT_NOT_IN_WEBSITE;
                continue;
            }

            if (!$this->isSalable($product)) {
                $errors[] = sprintf('SKU "%s": product is not saleable.', $sku);
                $primaryCode = ErrorCode::PRODUCT_NOT_SALEABLE;
                continue;
            }

            if (!$this->hasStock($product, $qty)) {
                $errors[] = sprintf('SKU "%s": requested quantity (%s) is not available in stock.', $sku, $qty);
                $primaryCode = ErrorCode::INSUFFICIENT_QTY;
                continue;
            }

            $products[$sku] = $product;
        }

        if ($errors) {
            throw new IntegrationException(
                new Phrase('Product validation failed: %1', [implode(' ', $errors)]),
                $primaryCode,
                $errors
            );
        }

        return $products;
    }

    /**
     * @param ProductInterface $product
     * @return bool
     */
    private function isSalable(ProductInterface $product): bool
    {
        try {
            // Product loaded via repository is a catalog product model exposing isSalable().
            return (bool) $product->isSalable();
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * @param ProductInterface $product
     * @param float            $qty
     * @return bool
     */
    private function hasStock(ProductInterface $product, float $qty): bool
    {
        try {
            return (bool) $this->stockState->checkQty((int) $product->getId(), $qty);
        } catch (\Throwable $e) {
            return false;
        }
    }
}
