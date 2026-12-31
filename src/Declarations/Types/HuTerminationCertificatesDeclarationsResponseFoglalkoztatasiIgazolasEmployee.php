<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;

class HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployee extends JsonSerializableType
{
    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?string $birthName
     */
    #[JsonProperty('birthName')]
    public ?string $birthName;

    /**
     * @var ?string $birthPlace
     */
    #[JsonProperty('birthPlace')]
    public ?string $birthPlace;

    /**
     * @var ?DateTime $birthDate
     */
    #[JsonProperty('birthDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $birthDate;

    /**
     * @var ?string $motherName
     */
    #[JsonProperty('motherName')]
    public ?string $motherName;

    /**
     * @var ?string $taxId
     */
    #[JsonProperty('taxId')]
    public ?string $taxId;

    /**
     * @var ?string $socialSecurityNumber
     */
    #[JsonProperty('socialSecurityNumber')]
    public ?string $socialSecurityNumber;

    /**
     * @var ?string $address
     */
    #[JsonProperty('address')]
    public ?string $address;

    /**
     * @param array{
     *   name: string,
     *   birthName?: ?string,
     *   birthPlace?: ?string,
     *   birthDate?: ?DateTime,
     *   motherName?: ?string,
     *   taxId?: ?string,
     *   socialSecurityNumber?: ?string,
     *   address?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->birthName = $values['birthName'] ?? null;
        $this->birthPlace = $values['birthPlace'] ?? null;
        $this->birthDate = $values['birthDate'] ?? null;
        $this->motherName = $values['motherName'] ?? null;
        $this->taxId = $values['taxId'] ?? null;
        $this->socialSecurityNumber = $values['socialSecurityNumber'] ?? null;
        $this->address = $values['address'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
