<?php
/**
 * Eighteentech_OrderIntegration — Integration log search results.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogSearchResultsInterface;
use Magento\Framework\Api\SearchResults;

/**
 * Concrete search-results container so the repository's strictly typed
 * getList(): IntegrationLogSearchResultsInterface can return a real instance of
 * the interface (the generic framework SearchResults does not implement it).
 */
class IntegrationLogSearchResults extends SearchResults implements IntegrationLogSearchResultsInterface
{
}
