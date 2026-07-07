<?php
/**
 * Eighteentech_OrderIntegration — Applies lifecycle transitions to an order.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service;

use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Eighteentech\OrderIntegration\Model\Order\Lifecycle;
use Magento\Framework\Phrase;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Email\Sender\OrderCommentSender;

/**
 * Translates an external lifecycle key into a Magento {state, status} transition,
 * records a status-history comment and (optionally) notifies the customer.
 */
class StatusMapper
{
    /**
     * @param OrderRepositoryInterface $orderRepository
     * @param OrderCommentSender       $orderCommentSender
     */
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly OrderCommentSender $orderCommentSender
    ) {
    }

    /**
     * Apply the transition and persist the order.
     *
     * @param Order       $order
     * @param string      $statusKey
     * @param string|null $comment
     * @param bool        $notify
     * @param bool        $visibleOnFront
     * @return array{status: string, label: string}
     * @throws IntegrationException
     */
    public function apply(
        Order $order,
        string $statusKey,
        ?string $comment,
        bool $notify,
        bool $visibleOnFront
    ): array {
        $mapping = Lifecycle::resolve($statusKey);
        if ($mapping === null) {
            throw new IntegrationException(
                new Phrase('Unknown status "%1". Valid statuses: %2.', [
                    $statusKey,
                    implode(', ', array_keys(Lifecycle::map())),
                ]),
                ErrorCode::INVALID_STATUS,
                ['valid_statuses' => array_keys(Lifecycle::map())]
            );
        }

        $key = Lifecycle::normalize($statusKey);
        $label = $mapping['label'];
        $commentText = $comment !== null && $comment !== ''
            ? $comment
            : (string) new Phrase('Status updated to "%1" via integration.', [$label]);

        if ($key === Lifecycle::CANCELLED) {
            $appliedStatus = $this->cancel($order, $commentText, $notify, $visibleOnFront);
        } else {
            $appliedStatus = $this->transition(
                $order,
                $mapping['state'],
                $mapping['status'],
                $commentText,
                $notify,
                $visibleOnFront
            );
        }

        $this->orderRepository->save($order);

        if ($notify) {
            try {
                $this->orderCommentSender->send($order, true, $commentText);
            } catch (\Throwable $e) {
                // Notification failure must never fail the status update itself.
                $order->addCommentToStatusHistory(
                    (string) new Phrase('Customer notification could not be sent: %1', [$e->getMessage()])
                );
                $this->orderRepository->save($order);
            }
        }

        return ['status' => $appliedStatus, 'label' => $label];
    }

    /**
     * @param Order  $order
     * @param string $commentText
     * @param bool   $notify
     * @param bool   $visibleOnFront
     * @return string
     */
    private function cancel(Order $order, string $commentText, bool $notify, bool $visibleOnFront): string
    {
        if ($order->canCancel()) {
            $order->cancel();
        }
        $history = $order->addCommentToStatusHistory($commentText, $order->getStatus(), $visibleOnFront);
        $history->setIsCustomerNotified($notify);

        return (string) $order->getStatus();
    }

    /**
     * @param Order       $order
     * @param string|null $state
     * @param string|null $status
     * @param string      $commentText
     * @param bool        $notify
     * @param bool        $visibleOnFront
     * @return string
     */
    private function transition(
        Order $order,
        ?string $state,
        ?string $status,
        string $commentText,
        bool $notify,
        bool $visibleOnFront
    ): string {
        if ($state !== null) {
            $order->setState($state);
        }
        $historyStatus = $status ?? (string) $order->getStatus();
        $history = $order->addCommentToStatusHistory($commentText, $historyStatus, $visibleOnFront);
        $history->setIsCustomerNotified($notify);

        return $historyStatus;
    }
}
