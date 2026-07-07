<?php
/**
 * Eighteentech_OrderIntegration — Logger Handler
 * Writes to var/log/order_integration.log
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Logger;

use Magento\Framework\Logger\Handler\Base;
use Monolog\Logger;

class Handler extends Base
{
    /**
     * @var int
     */
    protected $loggerType = Logger::DEBUG;

    /**
     * @var string
     */
    protected $fileName = '/var/log/order_integration.log';
}
