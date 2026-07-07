<?php
/**
 * Eighteentech_OrderIntegration — Integration log collection.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\ResourceModel\IntegrationLog;

use Eighteentech\OrderIntegration\Model\IntegrationLog;
use Eighteentech\OrderIntegration\Model\ResourceModel\IntegrationLog as IntegrationLogResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * @inheritDoc
 */
class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'log_id';

    /**
     * @inheritDoc
     */
    protected function _construct()
    {
        $this->_init(IntegrationLog::class, IntegrationLogResource::class);
    }
}
