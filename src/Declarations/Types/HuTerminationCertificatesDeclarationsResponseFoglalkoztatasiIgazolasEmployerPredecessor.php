<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployerPredecessor extends JsonSerializableType
{
    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?string $address
     */
    #[JsonProperty('address')]
    public ?string $address;

    /**
     * @var ?string $taxNumber
     */
    #[JsonProperty('taxNumber')]
    public ?string $taxNumber;

    /**
     * @var ?string $periodFrom
     */
    #[JsonProperty('periodFrom')]
    public ?string $periodFrom;

    /**
     * @var ?string $periodTo
     */
    #[JsonProperty('periodTo')]
    public ?string $periodTo;

    /**
     * @var ?string $relationshipType
     */
    #[JsonProperty('relationshipType')]
    public ?string $relationshipType;

    /**
     * @param array{
     *   name: string,
     *   address?: ?string,
     *   taxNumber?: ?string,
     *   periodFrom?: ?string,
     *   periodTo?: ?string,
     *   relationshipType?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->address = $values['address'] ?? null;
        $this->taxNumber = $values['taxNumber'] ?? null;
        $this->periodFrom = $values['periodFrom'] ?? null;
        $this->periodTo = $values['periodTo'] ?? null;
        $this->relationshipType = $values['relationshipType'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
