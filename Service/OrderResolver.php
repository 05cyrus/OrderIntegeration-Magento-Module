<?php
/**
 * Eighteentech_OrderIntegration — Resolves an order from external identifiers.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service;

use Eighteentech\OrderIntegration\Api\Data\OrderIdentityInterface;
use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Phrase;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Model\Order;

/**
 * Resolution precedence: Magento order id -> increment id -> external order id.
 */
class OrderResolver
{
    /**
     * @param OrderRepositoryInterface $orderRepository
     * @param SearchCriteriaBuilder    $searchCriteriaBuilder
     */
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly SearchCriteriaBuilder $searchCriteriaBuilder
    ) {
    }

    /**
     * Resolve the order referenced by the request identifiers.
     *
     * @param OrderIdentityInterface $identity
     * @return Order
     * @throws IntegrationException
     */
    public function resolve(OrderIdentityInterface $identity): Order
    {
        if ($identity->getOrderId()) {
            return $this->byId((int) $identity->getOrderId());
        }

        if ($identity->getIncrementId() !== null && $identity->getIncrementId() !== '') {
            return $this->byField(OrderIdentityInterface::INCREMENT_ID, (string) $identity->getIncrementId());
        }

        if ($identity->getExternalOrderId() !== null && $identity->getExternalOrderId() !== '') {
            return $this->byField('ext_order_id', (string) $identity->getExternalOrderId());
        }

        throw new IntegrationException(
            new Phrase('No order identifier supplied. Provide order_id, increment_id or external_order_id.'),
            ErrorCode::ORDER_IDENTIFIER_MISSING
        );
    }

    /**
     * Find an order by external order id without throwing when absent.
     *
     * @param string $externalOrderId
     * @return Order|null
     */
    public function findByExternalId(string $externalOrderId): ?Order
    {
        $criteria = $this->searchCriteriaBuilder
            ->addFilter('ext_order_id', $externalOrderId)
            ->setPageSize(1)
            ->create();

        $items = $this->orderRepository->getList($criteria)->getItems();
        /** @var Order|null $order */
        $order = $items ? reset($items) : null;

        return $order;
    }

    /**
     * @param int $orderId
     * @return Order
     * @throws IntegrationException
     */
    private function byId(int $orderId): Order
    {
        try {
            /** @var Order $order */
            $order = $this->orderRepository->get($orderId);
        } catch (\Exception $e) {
            throw new IntegrationException(
                new Phrase('Order with id "%1" was not found.', [$orderId]),
                ErrorCode::ORDER_NOT_FOUND,
                [],
                $e
            );
        }

        return $order;
    }

    /**
     * @param string $field
     * @param string $value
     * @return Order
     * @throws IntegrationException
     */
    private function byField(string $field, string $value): Order
    {
        $criteria = $this->searchCriteriaBuilder
            ->addFilter($field, $value)
            ->setPageSize(1)
            ->create();

        $items = $this->orderRepository->getList($criteria)->getItems();
        if (!$items) {
            throw new IntegrationException(
                new Phrase('Order with %1 "%2" was not found.', [$field, $value]),
                ErrorCode::ORDER_NOT_FOUND
            );
        }

        /** @var Order $order */
        $order = reset($items);

        return $order;
    }
}
