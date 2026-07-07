<?php
/**
 * Eighteentech_OrderIntegration — Log status option source (admin grid filter).
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Config\Source;

use Eighteentech\OrderIntegration\Model\LogStatus;
use Magento\Framework\Data\OptionSourceInterface;

/**
 * Provides the list of processing statuses for grid filters and column rendering.
 */
class LogStatusOptions implements OptionSourceInterface
{
    /**
     * @inheritDoc
     *
     * @return array<int, array{value: string, label: string}>
     */
    public function toOptionArray(): array
    {
        $options = [];
        foreach (LogStatus::labels() as $value => $label) {
            $options[] = ['value' => $value, 'label' => __($label)];
        }

        return $options;
    }
}
