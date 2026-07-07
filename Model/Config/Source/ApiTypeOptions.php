<?php
/**
 * Eighteentech_OrderIntegration — API type option source (admin grid filter).
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Config\Source;

use Eighteentech\OrderIntegration\Model\ApiType;
use Magento\Framework\Data\OptionSourceInterface;

/**
 * Provides the list of API types for grid filters and column rendering.
 */
class ApiTypeOptions implements OptionSourceInterface
{
    /**
     * @inheritDoc
     *
     * @return array<int, array{value: string, label: string}>
     */
    public function toOptionArray(): array
    {
        $options = [];
        foreach (ApiType::labels() as $value => $label) {
            $options[] = ['value' => $value, 'label' => __($label)];
        }

        return $options;
    }
}
