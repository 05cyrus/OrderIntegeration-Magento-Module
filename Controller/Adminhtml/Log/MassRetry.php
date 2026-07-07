<?php
/**
 * Eighteentech_OrderIntegration — Admin: mass retry of selected logs.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Controller\Adminhtml\Log;

use Eighteentech\OrderIntegration\Model\ResourceModel\IntegrationLog\CollectionFactory;
use Eighteentech\OrderIntegration\Service\Retry\RetryProcessor;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Ui\Component\MassAction\Filter;

/**
 * Re-pushes every selected (non-successful) log row.
 */
class MassRetry extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'Eighteentech_OrderIntegration::retry';

    /**
     * @param Context           $context
     * @param Filter            $filter
     * @param CollectionFactory $collectionFactory
     * @param RetryProcessor    $retryProcessor
     */
    public function __construct(
        Context $context,
        private readonly Filter $filter,
        private readonly CollectionFactory $collectionFactory,
        private readonly RetryProcessor $retryProcessor
    ) {
        parent::__construct($context);
    }

    /**
     * @return Redirect
     */
    public function execute(): Redirect
    {
        /** @var Redirect $redirect */
        $redirect = $this->resultRedirectFactory->create();

        try {
            $collection = $this->filter->getCollection($this->collectionFactory->create());
        } catch (\Throwable $e) {
            $this->messageManager->addErrorMessage(__('Could not resolve the selected records.'));
            return $redirect->setPath('*/*/index');
        }

        $succeeded = 0;
        $failed = 0;
        foreach ($collection as $log) {
            try {
                $result = $this->retryProcessor->retryById((int) $log->getLogId(), false);
                $result->getSuccess() ? $succeeded++ : $failed++;
            } catch (\Throwable $e) {
                $failed++;
            }
        }

        if ($succeeded > 0) {
            $this->messageManager->addSuccessMessage(__('%1 record(s) retried successfully.', $succeeded));
        }
        if ($failed > 0) {
            $this->messageManager->addErrorMessage(
                __('%1 record(s) failed, were skipped, or require manual confirmation (retry limit reached).', $failed)
            );
        }

        return $redirect->setPath('*/*/index');
    }
}
