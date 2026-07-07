<?php
/**
 * Eighteentech_OrderIntegration — Grid "Action" column (View / Retry).
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Ui\Component\Listing\Column;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

/**
 * Renders per-row View and Retry actions in the integration log grid.
 */
class LogActions extends Column
{
    private const URL_VIEW  = 'eighteentech_orderintegration/log/view';
    private const URL_RETRY = 'eighteentech_orderintegration/log/retry';

    /**
     * @param ContextInterface    $context
     * @param UiComponentFactory  $uiComponentFactory
     * @param UrlInterface        $urlBuilder
     * @param array<string, mixed> $components
     * @param array<string, mixed> $data
     */
    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        private readonly UrlInterface $urlBuilder,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    /**
     * @param array<string, mixed> $dataSource
     * @return array<string, mixed>
     */
    public function prepareDataSource(array $dataSource): array
    {
        if (!isset($dataSource['data']['items'])) {
            return $dataSource;
        }

        $name = $this->getData('name');
        $idField = IntegrationLogInterface::LOG_ID;

        foreach ($dataSource['data']['items'] as &$item) {
            if (!isset($item[$idField])) {
                continue;
            }
            $logId = (int) $item[$idField];

            $item[$name]['view'] = [
                'href'  => $this->urlBuilder->getUrl(self::URL_VIEW, ['id' => $logId]),
                'label' => (string) __('View'),
            ];
            $item[$name]['retry'] = [
                'href'    => $this->urlBuilder->getUrl(self::URL_RETRY, ['id' => $logId]),
                'label'   => (string) __('Retry'),
                'confirm' => [
                    'title'   => (string) __('Re-push request'),
                    'message' => (string) __('Re-push log #%1 now? The retry count will be incremented.', $logId),
                ],
            ];
        }
        unset($item);

        return $dataSource;
    }
}
