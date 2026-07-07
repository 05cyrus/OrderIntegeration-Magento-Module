<?php
/**
 * Eighteentech_OrderIntegration — Data patch: custom order statuses.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Setup\Patch\Data;

use Eighteentech\OrderIntegration\Model\Order\Lifecycle;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Sales\Model\Order\Status;
use Magento\Sales\Model\Order\StatusFactory;
use Magento\Sales\Model\ResourceModel\Order\Status as StatusResource;

/**
 * Registers the custom lifecycle statuses (Confirmed, Packed, Ready to Ship,
 * Dispatched, In Transit, Out for Delivery, Delivered, Returned) and assigns each
 * to its Magento state, so {@see \Eighteentech\OrderIntegration\Service\StatusMapper}
 * can apply them. Idempotent — safe to run repeatedly.
 */
class AddOrderStatuses implements DataPatchInterface
{
    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param StatusFactory            $statusFactory
     * @param StatusResource           $statusResource
     */
    public function __construct(
        private readonly ModuleDataSetupInterface $moduleDataSetup,
        private readonly StatusFactory $statusFactory,
        private readonly StatusResource $statusResource
    ) {
    }

    /**
     * @inheritDoc
     */
    public function apply(): self
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        foreach (Lifecycle::customStatuses() as $definition) {
            $this->createStatus($definition['code'], $definition['label']);
            $this->assignState($definition['code'], $definition['state']);
        }

        $this->moduleDataSetup->getConnection()->endSetup();

        return $this;
    }

    /**
     * @param string $code
     * @param string $label
     * @return void
     */
    private function createStatus(string $code, string $label): void
    {
        /** @var Status $status */
        $status = $this->statusFactory->create();
        $status->setData([
            'status' => $code,
            'label'  => $label,
        ]);

        try {
            $this->statusResource->save($status);
        } catch (\Magento\Framework\Exception\AlreadyExistsException $e) {
            // Status already present from a previous run; nothing to do.
        }
    }

    /**
     * @param string $code
     * @param string $state
     * @return void
     */
    private function assignState(string $code, string $state): void
    {
        /** @var Status $status */
        $status = $this->statusFactory->create();
        $status->load($code);
        if (!$status->getStatus()) {
            $status->setData('status', $code);
        }

        try {
            $status->assignState($state, false, true);
        } catch (\Exception $e) {
            // State assignment already exists; safe to ignore.
        }
    }

    /**
     * @inheritDoc
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function getAliases(): array
    {
        return [];
    }
}
