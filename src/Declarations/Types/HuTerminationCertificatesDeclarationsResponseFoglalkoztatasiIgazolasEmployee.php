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
     * @var ?DateTime $birthDate
     */
    #[JsonProperty('birthDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $birthDate;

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
     *   birthDate?: ?DateTime,
     *   taxId?: ?string,
     *   socialSecurityNumber?: ?string,
     *   address?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->birthDate = $values['birthDate'] ?? null;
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
