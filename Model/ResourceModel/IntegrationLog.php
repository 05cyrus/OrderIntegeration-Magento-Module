<?php
/**
 * Eighteentech_OrderIntegration — Integration log resource model.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

/**
 * @inheritDoc
 */
class IntegrationLog extends AbstractDb
{
    public const MAIN_TABLE = 'eighteentech_order_integration_log';
    public const ID_FIELD   = 'log_id';

    /**
     * @inheritDoc
     */
    protected function _construct()
    {
        $this->_init(self::MAIN_TABLE, self::ID_FIELD);
    }
}
