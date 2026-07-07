<?php
/**
 * Eighteentech_OrderIntegration — Integration log repository.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Eighteentech\OrderIntegration\Api\Data\IntegrationLogSearchResultsInterface;
use Eighteentech\OrderIntegration\Api\Data\IntegrationLogSearchResultsInterfaceFactory;
use Eighteentech\OrderIntegration\Api\IntegrationLogRepositoryInterface;
use Eighteentech\OrderIntegration\Model\ResourceModel\IntegrationLog as IntegrationLogResource;
use Eighteentech\OrderIntegration\Model\ResourceModel\IntegrationLog\CollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Phrase;

/**
 * @inheritDoc
 */
class IntegrationLogRepository implements IntegrationLogRepositoryInterface
{
    /**
     * @param IntegrationLogResource                       $resource
     * @param IntegrationLogFactory                        $logFactory
     * @param CollectionFactory                            $collectionFactory
     * @param IntegrationLogSearchResultsInterfaceFactory  $searchResultsFactory
     * @param CollectionProcessorInterface                 $collectionProcessor
     */
    public function __construct(
        private readonly IntegrationLogResource $resource,
        private readonly IntegrationLogFactory $logFactory,
        private readonly CollectionFactory $collectionFactory,
        private readonly IntegrationLogSearchResultsInterfaceFactory $searchResultsFactory,
        private readonly CollectionProcessorInterface $collectionProcessor
    ) {
    }

    /**
     * @inheritDoc
     */
    public function save(IntegrationLogInterface $log): IntegrationLogInterface
    {
        try {
            /** @var IntegrationLog $log */
            $this->resource->save($log);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(
                new Phrase('Could not save the integration log: %1', [$e->getMessage()]),
                $e
            );
        }

        return $log;
    }

    /**
     * @inheritDoc
     */
    public function getById(int $logId): IntegrationLogInterface
    {
        /** @var IntegrationLog $log */
        $log = $this->logFactory->create();
        $this->resource->load($log, $logId);
        if (!$log->getLogId()) {
            throw new NoSuchEntityException(
                new Phrase('Integration log with id "%1" does not exist.', [$logId])
            );
        }

        return $log;
    }

    /**
     * @inheritDoc
     */
    public function getList(SearchCriteriaInterface $searchCriteria): IntegrationLogSearchResultsInterface
    {
        $collection = $this->collectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);

        /** @var IntegrationLogSearchResultsInterface $searchResults */
        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }

    /**
     * @inheritDoc
     */
    public function delete(IntegrationLogInterface $log): bool
    {
        try {
            /** @var IntegrationLog $log */
            $this->resource->delete($log);
        } catch (\Exception $e) {
            throw new CouldNotDeleteException(
                new Phrase('Could not delete the integration log: %1', [$e->getMessage()]),
                $e
            );
        }

        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById(int $logId): bool
    {
        return $this->delete($this->getById($logId));
    }
}
