<?php
/**
 * Eighteentech_OrderIntegration — CLI: prune old success logs.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Console\Command;

use Eighteentech\OrderIntegration\Service\LogCleaner;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Usage:
 *   bin/magento eighteentech:order-integration:cleanup
 */
class CleanupCommand extends Command
{
    /**
     * @param LogCleaner  $logCleaner
     * @param string|null $name
     */
    public function __construct(
        private readonly LogCleaner $logCleaner,
        ?string $name = null
    ) {
        parent::__construct($name);
    }

    /**
     * @inheritDoc
     */
    protected function configure(): void
    {
        $this->setName('eighteentech:order-integration:cleanup')
            ->setDescription('Delete old successful Order Integration log rows (per retention config).');
    }

    /**
     * @inheritDoc
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $deleted = $this->logCleaner->prune();
        $output->writeln(sprintf('<info>Removed %d old success log row(s).</info>', $deleted));

        return Command::SUCCESS;
    }
}
