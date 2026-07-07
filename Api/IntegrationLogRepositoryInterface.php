<?php
/**
 * Eighteentech_OrderIntegration — Integration log repository contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api;

use Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface;
use Eighteentech\OrderIntegration\Api\Data\IntegrationLogSearchResultsInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Repository for {@see IntegrationLogInterface} entities.
 */
interface IntegrationLogRepositoryInterface
{
    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface $log
     * @return \Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface
     * @throws CouldNotSaveException
     */
    public function save(IntegrationLogInterface $log): IntegrationLogInterface;

    /**
     * @param int $logId
     * @return \Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $logId): IntegrationLogInterface;

    /**
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Eighteentech\OrderIntegration\Api\Data\IntegrationLogSearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria): IntegrationLogSearchResultsInterface;

    /**
     * @param \Eighteentech\OrderIntegration\Api\Data\IntegrationLogInterface $log
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(IntegrationLogInterface $log): bool;

    /**
     * @param int $logId
     * @return bool
     * @throws NoSuchEntityException
     * @throws CouldNotDeleteException
     */
    public function deleteById(int $logId): bool;
}
