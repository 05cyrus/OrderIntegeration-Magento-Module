<?php
/**
 * Eighteentech_OrderIntegration — UI grid collection for the log listing.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\ResourceModel\IntegrationLog\Grid;

use Magento\Framework\View\Element\UiComponent\DataProvider\SearchResult;

/**
 * Grid data source. Main table and resource model are supplied via di.xml so the
 * UI DataProvider can page/filter/sort the integration log table directly.
 */
class Collection extends SearchResult
{
}
