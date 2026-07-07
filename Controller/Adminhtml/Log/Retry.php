<?php
/**
 * Eighteentech_OrderIntegration — Admin: manual retry of a single log.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Controller\Adminhtml\Log;

use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Eighteentech\OrderIntegration\Service\Retry\RetryProcessor;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\Result\Redirect;

/**
 * Reuses the original request JSON and re-pushes it immediately. When the retry
 * limit has been reached, a forced attempt requires the explicit "force" flag.
 */
class Retry extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'Eighteentech_OrderIntegration::retry';

    /**
     * @param Context        $context
     * @param RetryProcessor $retryProcessor
     */
    public function __construct(
        Context $context,
        private readonly RetryProcessor $retryProcessor
    ) {
        parent::__construct($context);
    }

    /**
     * @return Redirect
     */
    public function execute(): Redirect
    {
        $logId = (int) $this->getRequest()->getParam('id');
        $force = (bool) $this->getRequest()->getParam('force', false);

        /** @var Redirect $redirect */
        $redirect = $this->resultRedirectFactory->create();

        try {
            $result = $this->retryProcessor->retryById($logId, $force);
            if ($result->getSuccess()) {
                $this->messageManager->addSuccessMessage(
                    __('Log #%1 retried successfully: %2', $logId, $result->getMessage())
                );
            } else {
                $this->messageManager->addErrorMessage(
                    __('Retry of log #%1 failed [%2]: %3', $logId, (string) $result->getErrorCode(), $result->getMessage())
                );
            }
        } catch (IntegrationException $e) {
            if ($e->getErrorCode() === ErrorCode::RETRY_LIMIT_REACHED) {
                $this->messageManager->addWarningMessage(
                    __('%1 Use the "Force Retry" button on this page to attempt it anyway.', $e->getMessage())
                );
            } else {
                $this->messageManager->addErrorMessage($e->getMessage());
            }
        } catch (\Throwable $e) {
            $this->messageManager->addErrorMessage(__('Unexpected error while retrying: %1', $e->getMessage()));
        }

        return $redirect->setPath('*/*/view', ['id' => $logId]);
    }
}
