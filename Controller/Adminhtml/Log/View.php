<?php
/**
 * Eighteentech_OrderIntegration — Admin: view a single log.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Controller\Adminhtml\Log;

use Eighteentech\OrderIntegration\Api\IntegrationLogRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

/**
 * Shows request/response JSON, error details and retry bookkeeping for one log.
 */
class View extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'Eighteentech_OrderIntegration::logs';

    /**
     * @param Context                           $context
     * @param PageFactory                       $resultPageFactory
     * @param IntegrationLogRepositoryInterface $logRepository
     */
    public function __construct(
        Context $context,
        private readonly PageFactory $resultPageFactory,
        private readonly IntegrationLogRepositoryInterface $logRepository
    ) {
        parent::__construct($context);
    }

    /**
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        $logId = (int) $this->getRequest()->getParam('id');

        try {
            $this->logRepository->getById($logId);
        } catch (NoSuchEntityException $e) {
            $this->messageManager->addErrorMessage(__('This integration log no longer exists.'));
            $resultRedirect = $this->resultRedirectFactory->create();
            return $resultRedirect->setPath('*/*/index');
        }

        /** @var Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Eighteentech_OrderIntegration::logs');
        $resultPage->getConfig()->getTitle()->prepend(__('Integration Log #%1', $logId));

        return $resultPage;
    }
}
