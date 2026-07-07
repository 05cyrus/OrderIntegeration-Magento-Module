<?php
/**
 * Eighteentech_OrderIntegration — Address payload implementation.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Model\Data;

use Eighteentech\OrderIntegration\Api\Data\AddressRequestInterface;

/**
 * @inheritDoc
 */
class AddressRequest implements AddressRequestInterface
{
    /** @var string|null */
    private $firstname;

    /** @var string|null */
    private $lastname;

    /** @var string|null */
    private $company;

    /** @var string[] */
    private $street = [];

    /** @var string|null */
    private $city;

    /** @var string|null */
    private $region;

    /** @var int|null */
    private $regionId;

    /** @var string|null */
    private $postcode;

    /** @var string|null */
    private $countryId;

    /** @var string|null */
    private $telephone;

    /** @var string|null */
    private $email;

    /** @var string|null */
    private $vatId;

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
    public function setFirstname(?string $firstname): AddressRequestInterface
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
    public function setLastname(?string $lastname): AddressRequestInterface
    {
        $this->lastname = $lastname;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getCompany(): ?string
    {
        return $this->company;
    }

    /**
     * @inheritDoc
     */
    public function setCompany(?string $company): AddressRequestInterface
    {
        $this->company = $company;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getStreet(): array
    {
        return $this->street;
    }

    /**
     * @inheritDoc
     */
    public function setStreet(array $street): AddressRequestInterface
    {
        $this->street = array_values($street);
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getCity(): ?string
    {
        return $this->city;
    }

    /**
     * @inheritDoc
     */
    public function setCity(?string $city): AddressRequestInterface
    {
        $this->city = $city;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getRegion(): ?string
    {
        return $this->region;
    }

    /**
     * @inheritDoc
     */
    public function setRegion(?string $region): AddressRequestInterface
    {
        $this->region = $region;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getRegionId(): ?int
    {
        return $this->regionId;
    }

    /**
     * @inheritDoc
     */
    public function setRegionId(?int $regionId): AddressRequestInterface
    {
        $this->regionId = $regionId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getPostcode(): ?string
    {
        return $this->postcode;
    }

    /**
     * @inheritDoc
     */
    public function setPostcode(?string $postcode): AddressRequestInterface
    {
        $this->postcode = $postcode;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getCountryId(): ?string
    {
        return $this->countryId;
    }

    /**
     * @inheritDoc
     */
    public function setCountryId(?string $countryId): AddressRequestInterface
    {
        $this->countryId = $countryId;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    /**
     * @inheritDoc
     */
    public function setTelephone(?string $telephone): AddressRequestInterface
    {
        $this->telephone = $telephone;
        return $this;
    }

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
    public function setEmail(?string $email): AddressRequestInterface
    {
        $this->email = $email;
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getVatId(): ?string
    {
        return $this->vatId;
    }

    /**
     * @inheritDoc
     */
    public function setVatId(?string $vatId): AddressRequestInterface
    {
        $this->vatId = $vatId;
        return $this;
    }
}
