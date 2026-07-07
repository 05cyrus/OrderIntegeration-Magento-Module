<?php
/**
 * Eighteentech_OrderIntegration — Customer payload implementation.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Data;

use Eighteentech\OrderIntegration\Api\Data\CustomerRequestInterface;

/**
 * @inheritDoc
 */
class CustomerRequest implements CustomerRequestInterface
{
    /** @var string|null */
    private $email;

    /** @var string|null */
    private $firstname;

    /** @var string|null */
    private $lastname;

    /** @var string|null */
    private $mobile;

    /** @var int|null */
    private $groupId;

    /**
     * @inheritDoc
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * @inheritDoc
     */
    public function setEmail(?string $email): CustomerRequestInterface
    {
        $this->email = $email;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    /**
     * @inheritDoc
     */
    public function setFirstname(?string $firstname): CustomerRequestInterface
    {
        $this->firstname = $firstname;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    /**
     * @inheritDoc
     */
    public function setLastname(?string $lastname): CustomerRequestInterface
    {
        $this->lastname = $lastname;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getMobile(): ?string
    {
        return $this->mobile;
    }

    /**
     * @inheritDoc
     */
    public function setMobile(?string $mobile): CustomerRequestInterface
    {
        $this->mobile = $mobile;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getGroupId(): ?int
    {
        return $this->groupId;
    }

    /**
     * @inheritDoc
     */
    public function setGroupId(?int $groupId): CustomerRequestInterface
    {
        $this->groupId = $groupId === null ? null : (int) $groupId;
        return $this;
    }
}
