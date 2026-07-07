<?php
/**
 * Eighteentech_OrderIntegration — Address payload contract.
 */
declare(strict_types=1);

namespace Eighteentech\OrderIntegration\Api\Data;

/**
 * Billing / shipping address payload.
 */
interface AddressRequestInterface
{
    public const FIRSTNAME  = 'firstname';
    public const LASTNAME   = 'lastname';
    public const COMPANY    = 'company';
    public const STREET     = 'street';
    public const CITY       = 'city';
    public const REGION     = 'region';
    public const REGION_ID  = 'region_id';
    public const POSTCODE   = 'postcode';
    public const COUNTRY_ID = 'country_id';
    public const TELEPHONE  = 'telephone';
    public const EMAIL      = 'email';
    public const VAT_ID     = 'vat_id';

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
     * @return string|null
     */
    public function getCompany(): ?string;

    /**
     * @param string|null $company
     * @return $this
     */
    public function setCompany(?string $company): self;

    /**
     * Street lines.
     *
     * @return string[]
     */
    public function getStreet(): array;

    /**
     * @param string[] $street
     * @return $this
     */
    public function setStreet(array $street): self;

    /**
     * @return string|null
     */
    public function getCity(): ?string;

    /**
     * @param string|null $city
     * @return $this
     */
    public function setCity(?string $city): self;

    /**
     * @return string|null
     */
    public function getRegion(): ?string;

    /**
     * @param string|null $region
     * @return $this
     */
    public function setRegion(?string $region): self;

    /**
     * @return int|null
     */
    public function getRegionId(): ?int;

    /**
     * @param int|null $regionId
     * @return $this
     */
    public function setRegionId(?int $regionId): self;

    /**
     * @return string|null
     */
    public function getPostcode(): ?string;

    /**
     * @param string|null $postcode
     * @return $this
     */
    public function setPostcode(?string $postcode): self;

    /**
     * ISO-2 country code.
     *
     * @return string|null
     */
    public function getCountryId(): ?string;

    /**
     * @param string|null $countryId
     * @return $this
     */
    public function setCountryId(?string $countryId): self;

    /**
     * @return string|null
     */
    public function getTelephone(): ?string;

    /**
     * @param string|null $telephone
     * @return $this
     */
    public function setTelephone(?string $telephone): self;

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
    public function getVatId(): ?string;

    /**
     * @param string|null $vatId
     * @return $this
     */
    public function setVatId(?string $vatId): self;
}
