<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

class HuTerminationCertificatesDeclarationsResponseJarulekIgazolas extends JsonSerializableType
{
    /**
     * @var int $taxYear
     */
    #[JsonProperty('taxYear')]
    public int $taxYear;

    /**
     * @var array<HuTerminationCertificatesDeclarationsResponseJarulekIgazolasPeriodsItem> $periods
     */
    #[JsonProperty('periods'), ArrayType([HuTerminationCertificatesDeclarationsResponseJarulekIgazolasPeriodsItem::class])]
    public array $periods;

    /**
     * @var string $totalContributionBase
     */
    #[JsonProperty('totalContributionBase')]
    public string $totalContributionBase;

    /**
     * @var string $totalContributionWithheld
     */
    #[JsonProperty('totalContributionWithheld')]
    public string $totalContributionWithheld;

    /**
     * @var string $totalFamilyContributionRelief
     */
    #[JsonProperty('totalFamilyContributionRelief')]
    public string $totalFamilyContributionRelief;

    /**
     * @var string $totalContributionPayable
     */
    #[JsonProperty('totalContributionPayable')]
    public string $totalContributionPayable;

    /**
     * @param array{
     *   taxYear: int,
     *   periods: array<HuTerminationCertificatesDeclarationsResponseJarulekIgazolasPeriodsItem>,
     *   totalContributionBase: string,
     *   totalContributionWithheld: string,
     *   totalFamilyContributionRelief: string,
     *   totalContributionPayable: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->taxYear = $values['taxYear'];
        $this->periods = $values['periods'];
        $this->totalContributionBase = $values['totalContributionBase'];
        $this->totalContributionWithheld = $values['totalContributionWithheld'];
        $this->totalFamilyContributionRelief = $values['totalFamilyContributionRelief'];
        $this->totalContributionPayable = $values['totalContributionPayable'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
