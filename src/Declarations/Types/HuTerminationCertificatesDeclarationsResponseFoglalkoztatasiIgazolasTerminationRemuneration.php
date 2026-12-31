<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

class HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasTerminationRemuneration extends JsonSerializableType
{
    /**
     * @var ?string $baseWage
     */
    #[JsonProperty('baseWage')]
    public ?string $baseWage;

    /**
     * @var ?string $absenceFee
     */
    #[JsonProperty('absenceFee')]
    public ?string $absenceFee;

    /**
     * @var array<HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasTerminationRemunerationOtherEntitlementsItem> $otherEntitlements
     */
    #[JsonProperty('otherEntitlements'), ArrayType([HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasTerminationRemunerationOtherEntitlementsItem::class])]
    public array $otherEntitlements;

    /**
     * @var string $severanceAmount
     */
    #[JsonProperty('severanceAmount')]
    public string $severanceAmount;

    /**
     * @param array{
     *   otherEntitlements: array<HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasTerminationRemunerationOtherEntitlementsItem>,
     *   severanceAmount: string,
     *   baseWage?: ?string,
     *   absenceFee?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->baseWage = $values['baseWage'] ?? null;
        $this->absenceFee = $values['absenceFee'] ?? null;
        $this->otherEntitlements = $values['otherEntitlements'];
        $this->severanceAmount = $values['severanceAmount'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
