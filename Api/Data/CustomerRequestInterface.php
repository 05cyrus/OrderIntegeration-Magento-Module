<?php
/**
 * Eighteentech_OrderIntegration — Customer payload contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

/**
 * Customer information used by the customer-mapping logic (Email -> Mobile -> Create).
 */
interface CustomerRequestInterface
{
    public const EMAIL     = 'email';
    public const FIRSTNAME = 'firstname';
    public const LASTNAME  = 'lastname';
    public const MOBILE    = 'mobile';
    public const GROUP_ID  = 'group_id';

    /**
     * @return string|null
     */
    public function getEmail(): ?string;

    /**
     * @param string|null $email
     * @return $this
     */
    public function setEmail(?string $email): self;

    /**
     * @return string|null
     */
    public function getFirstname(): ?string;

    /**
     * @param string|null $firstname
     * @return $this
     */
    public function setFirstname(?string $firstname): self;

    /**
     * @return string|null
     */
    public function getLastname(): ?string;

    /**
     * @param string|null $lastname
     * @return $this
     */
    public function setLastname(?string $lastname): self;

    /**
     * Mobile number, matched against the configurable mobile customer attribute.
     *
     * @return string|null
     */
    public function getMobile(): ?string;

    /**
     * @param string|null $mobile
     * @return $this
     */
    public function setMobile(?string $mobile): self;

    /**
     * Optional customer group id for a newly created customer.
     *
     * @return int|null
     */
    public function getGroupId(): ?int;

    /**
     * @param int|null $groupId
     * @return $this
     */
    public function setGroupId(?int $groupId): self;
}
