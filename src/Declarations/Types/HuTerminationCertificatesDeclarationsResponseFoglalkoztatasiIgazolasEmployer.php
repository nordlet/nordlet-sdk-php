<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployer extends JsonSerializableType
{
    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?string $taxNumber
     */
    #[JsonProperty('taxNumber')]
    public ?string $taxNumber;

    /**
     * @var ?string $teaorCode
     */
    #[JsonProperty('teaorCode')]
    public ?string $teaorCode;

    /**
     * @var ?string $address
     */
    #[JsonProperty('address')]
    public ?string $address;

    /**
     * @var ?HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployerPredecessor $predecessor
     */
    #[JsonProperty('predecessor')]
    public ?HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployerPredecessor $predecessor;

    /**
     * @param array{
     *   name: string,
     *   taxNumber?: ?string,
     *   teaorCode?: ?string,
     *   address?: ?string,
     *   predecessor?: ?HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployerPredecessor,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->taxNumber = $values['taxNumber'] ?? null;
        $this->teaorCode = $values['teaorCode'] ?? null;
        $this->address = $values['address'] ?? null;
        $this->predecessor = $values['predecessor'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
