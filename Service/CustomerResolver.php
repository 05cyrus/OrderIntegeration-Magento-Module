<?php
/**
 * Eighteentech_OrderIntegration — Customer mapping (Email -> Mobile -> Create).
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Service;

use Eighteentech\OrderIntegration\Api\Data\CustomerRequestInterface;
use Eighteentech\OrderIntegration\Exception\ErrorCode;
use Eighteentech\OrderIntegration\Exception\IntegrationException;
use Eighteentech\OrderIntegration\Helper\Config;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Customer\Api\Data\CustomerInterfaceFactory;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Phrase;

/**
 * Implements the required lookup sequence:
 *   1. Find by email.
 *   2. Else find by the configured mobile customer attribute.
 *   3. Else create a new customer.
 * Guest checkout is never used — a customer is always assigned to the quote.
 */
class CustomerResolver
{
    /**
     * @param CustomerRepositoryInterface $customerRepository
     * @param CustomerInterfaceFactory    $customerFactory
     * @param SearchCriteriaBuilder       $searchCriteriaBuilder
     * @param Config                      $config
     */
    public function __construct(
        private readonly CustomerRepositoryInterface $customerRepository,
        private readonly CustomerInterfaceFactory $customerFactory,
        private readonly SearchCriteriaBuilder $searchCriteriaBuilder,
        private readonly Config $config
    ) {
    }

    /**
     * Resolve (or create) the customer for an order.
     *
     * @param CustomerRequestInterface $request
     * @param int                      $websiteId
     * @param int                      $storeId
     * @param int|null                 $groupId
     * @return CustomerInterface
     * @throws IntegrationException
     */
    public function resolve(
        CustomerRequestInterface $request,
        int $websiteId,
        int $storeId,
        ?int $groupId = null
    ): CustomerInterface {
        $email = $request->getEmail() !== null ? trim((string) $request->getEmail()) : '';

        if ($email !== '') {
            $found = $this->findByEmail($email, $websiteId);
            if ($found !== null) {
                return $found;
            }
        }

        $mobile = $request->getMobile() !== null ? trim((string) $request->getMobile()) : '';
        if ($mobile !== '') {
            $found = $this->findByMobile($mobile, $websiteId);
            if ($found !== null) {
                return $found;
            }
        }

        return $this->create($request, $email, $mobile, $websiteId, $storeId, $groupId);
    }

    /**
     * @param string $email
     * @param int    $websiteId
     * @return CustomerInterface|null
     */
    private function findByEmail(string $email, int $websiteId): ?CustomerInterface
    {
        try {
            return $this->customerRepository->get($email, $websiteId);
        } catch (NoSuchEntityException $e) {
            return null;
        }
    }

    /**
     * @param string $mobile
     * @param int    $websiteId
     * @return CustomerInterface|null
     */
    private function findByMobile(string $mobile, int $websiteId): ?CustomerInterface
    {
        $attribute = $this->config->getMobileAttributeCode();
        $criteria = $this->searchCriteriaBuilder
            ->addFilter($attribute, $mobile)
            ->addFilter('website_id', $websiteId)
            ->setPageSize(1)
            ->create();

        $items = $this->customerRepository->getList($criteria)->getItems();

        return $items ? reset($items) : null;
    }

    /**
     * Create a new customer and assign the mobile attribute.
     *
     * @param CustomerRequestInterface $request
     * @param string                   $email
     * @param string                   $mobile
     * @param int                      $websiteId
     * @param int                      $storeId
     * @param int|null                 $groupId
     * @return CustomerInterface
     * @throws IntegrationException
     */
    private function create(
        CustomerRequestInterface $request,
        string $email,
        string $mobile,
        int $websiteId,
        int $storeId,
        ?int $groupId
    ): CustomerInterface {
        if ($email === '') {
            throw new IntegrationException(
                new Phrase('Customer email is required to create a new customer.'),
                ErrorCode::CUSTOMER_CREATION_FAILED
            );
        }

        $firstname = $request->getFirstname() !== null ? trim((string) $request->getFirstname()) : '';
        $lastname  = $request->getLastname() !== null ? trim((string) $request->getLastname()) : '';
        if ($firstname === '' || $lastname === '') {
            throw new IntegrationException(
                new Phrase('Customer first name and last name are required to create a new customer.'),
                ErrorCode::CUSTOMER_CREATION_FAILED
            );
        }

        $resolvedGroup = $request->getGroupId() ?? $groupId ?? $this->config->getDefaultCustomerGroupId($storeId);

        $customer = $this->customerFactory->create();
        $customer->setWebsiteId($websiteId);
        $customer->setStoreId($storeId);
        $customer->setEmail($email);
        $customer->setFirstname($firstname);
        $customer->setLastname($lastname);
        $customer->setGroupId((int) $resolvedGroup);

        if ($mobile !== '') {
            $customer->setCustomAttribute($this->config->getMobileAttributeCode(), $mobile);
        }

        try {
            return $this->customerRepository->save($customer);
        } catch (\Exception $e) {
            throw new IntegrationException(
                new Phrase('Failed to create customer: %1', [$e->getMessage()]),
                ErrorCode::CUSTOMER_CREATION_FAILED,
                [],
                $e
            );
        }
    }
}
