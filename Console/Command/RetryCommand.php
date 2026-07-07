<?php
/**
 * Eighteentech_OrderIntegration — CLI: process / re-push failed requests.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Console\Command;

use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Eighteentech\OrderIntegration\Service\Retry\RetryProcessor;
use Magento\Framework\App\State;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Usage:
 *   bin/magento eighteentech:order-integration:retry
 *   bin/magento eighteentech:order-integration:retry --type=order_create --limit=20
 *   bin/magento eighteentech:order-integration:retry --log-id=42 [--force]
 */
class RetryCommand extends Command
{
    private const OPT_LOG_ID = 'log-id';
    private const OPT_TYPE   = 'type';
    private const OPT_LIMIT  = 'limit';
    private const OPT_FORCE  = 'force';

    /**
     * @param RetryProcessor $retryProcessor
     * @param State          $appState
     * @param string|null    $name
     */
    public function __construct(
        private readonly RetryProcessor $retryProcessor,
        private readonly State $appState,
        ?string $name = null
    ) {
        parent::__construct($name);
    }

    /**
     * @inheritDoc
     */
    protected function configure(): void
    {
        $this->setName('eighteentech:order-integration:retry')
            ->setDescription('Re-push failed Order Integration requests (queue or a single log).')
            ->addOption(self::OPT_LOG_ID, 'i', InputOption::VALUE_REQUIRED, 'Retry a single log by id.')
            ->addOption(self::OPT_TYPE, 't', InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY, 'Restrict to api type(s).')
            ->addOption(self::OPT_LIMIT, 'l', InputOption::VALUE_REQUIRED, 'Maximum records to process.')
            ->addOption(self::OPT_FORCE, 'f', InputOption::VALUE_NONE, 'Force a single retry beyond the max retry count.');
    }

    /**
     * @inheritDoc
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->ensureAreaCode();

        $logId = $input->getOption(self::OPT_LOG_ID);
        if ($logId !== null) {
            return $this->retrySingle((int) $logId, (bool) $input->getOption(self::OPT_FORCE), $output);
        }

        $types = (array) $input->getOption(self::OPT_TYPE);
        $limit = $input->getOption(self::OPT_LIMIT);
        $stats = $this->retryProcessor->processQueue($types, $limit !== null ? (int) $limit : null);

        if ($stats['skipped']) {
            $output->writeln('<comment>Retry mechanism is disabled in configuration; nothing processed.</comment>');
            return Command::SUCCESS;
        }

        $output->writeln(sprintf(
            '<info>Retry complete:</info> processed=%d, succeeded=%d, failed=%d',
            $stats['processed'],
            $stats['succeeded'],
            $stats['failed']
        ));

        return Command::SUCCESS;
    }

    /**
     * @param int             $logId
     * @param bool            $force
     * @param OutputInterface $output
     * @return int
     */
    private function retrySingle(int $logId, bool $force, OutputInterface $output): int
    {
        try {
            $result = $this->retryProcessor->retryById($logId, $force);
        } catch (IntegrationException $e) {
            $output->writeln('<error>' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }

        if ($result->getSuccess()) {
            $output->writeln(sprintf('<info>Log #%d retried successfully: %s</info>', $logId, $result->getMessage()));
            return Command::SUCCESS;
        }

        $output->writeln(sprintf(
            '<error>Log #%d retry failed [%s]: %s</error>',
            $logId,
            (string) $result->getErrorCode(),
            $result->getMessage()
        ));
        return Command::FAILURE;
    }

    /**
     * Ensure an area code is set (commands can run without one).
     *
     * @return void
     */
    private function ensureAreaCode(): void
    {
        try {
            $this->appState->getAreaCode();
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            $this->appState->setAreaCode(\Magento\Framework\App\Area::AREA_ADMINHTML);
        }
    }
}
