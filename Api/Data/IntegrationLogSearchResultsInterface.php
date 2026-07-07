<?php
/**
 * Eighteentech_OrderIntegration — Integration log search results contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

/**
 * Typed search results for {@see \Eighteentech\OrderIntegration\Api\IntegrationLogRepositoryInterface::getList()}.
 */
interface IntegrationLogSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Note: no PHP return type — must stay compatible with the parent
     * SearchResultsInterface::getItems() (untyped). The element type is carried
     * by the @return annotation for Web API serialization.
     *
     * @return \Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface[]
     */
    public function getItems();

    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
