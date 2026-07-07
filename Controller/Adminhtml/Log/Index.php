<?php
/**
 * Eighteentech_OrderIntegration — Admin: log grid page.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Controller\Adminhtml\Log;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

/**
 * Renders the Order Integration Logs grid.
 */
class Index extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'Eighteentech_OrderIntegration::logs';

    /**
     * @param Context     $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        private readonly PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
    }

    /**
     * @return Page
     */
    public function execute(): Page
    {
        /** @var Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Eighteentech_OrderIntegration::logs');
        $resultPage->getConfig()->getTitle()->prepend(__('Order Integration Logs'));

        return $resultPage;
    }
}
