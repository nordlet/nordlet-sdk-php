<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

class HuTerminationCalculateDeclarationsResponseTaxPreview extends JsonSerializableType
{
    /**
     * @var string $incomeTax
     */
    #[JsonProperty('incomeTax')]
    public string $incomeTax;

    /**
     * @var string $employeeContributions
     */
    #[JsonProperty('employeeContributions')]
    public string $employeeContributions;

    /**
     * @var string $employerContributions
     */
    #[JsonProperty('employerContributions')]
    public string $employerContributions;

    /**
     * @var string $net
     */
    #[JsonProperty('net')]
    public string $net;

    /**
     * @var array<HuTerminationCalculateDeclarationsResponseTaxPreviewComponentsItem> $components
     */
    #[JsonProperty('components'), ArrayType([HuTerminationCalculateDeclarationsResponseTaxPreviewComponentsItem::class])]
    public array $components;

    /**
     * @param array{
     *   incomeTax: string,
     *   employeeContributions: string,
     *   employerContributions: string,
     *   net: string,
     *   components: array<HuTerminationCalculateDeclarationsResponseTaxPreviewComponentsItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->incomeTax = $values['incomeTax'];
        $this->employeeContributions = $values['employeeContributions'];
        $this->employerContributions = $values['employerContributions'];
        $this->net = $values['net'];
        $this->components = $values['components'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
