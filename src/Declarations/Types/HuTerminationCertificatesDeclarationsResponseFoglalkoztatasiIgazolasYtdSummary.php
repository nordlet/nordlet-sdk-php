<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasYtdSummary extends JsonSerializableType
{
    /**
     * @var int $taxYear
     */
    #[JsonProperty('taxYear')]
    public int $taxYear;

    /**
     * @var string $grossIncome
     */
    #[JsonProperty('grossIncome')]
    public string $grossIncome;

    /**
     * @var string $withheldSzja
     */
    #[JsonProperty('withheldSzja')]
    public string $withheldSzja;

    /**
     * @var string $contributionBase
     */
    #[JsonProperty('contributionBase')]
    public string $contributionBase;

    /**
     * @var string $withheldTb
     */
    #[JsonProperty('withheldTb')]
    public string $withheldTb;

    /**
     * @var string $familyContributionRelief
     */
    #[JsonProperty('familyContributionRelief')]
    public string $familyContributionRelief;

    /**
     * @var string $payableTb
     */
    #[JsonProperty('payableTb')]
    public string $payableTb;

    /**
     * @param array{
     *   taxYear: int,
     *   grossIncome: string,
     *   withheldSzja: string,
     *   contributionBase: string,
     *   withheldTb: string,
     *   familyContributionRelief: string,
     *   payableTb: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->taxYear = $values['taxYear'];
        $this->grossIncome = $values['grossIncome'];
        $this->withheldSzja = $values['withheldSzja'];
        $this->contributionBase = $values['contributionBase'];
        $this->withheldTb = $values['withheldTb'];
        $this->familyContributionRelief = $values['familyContributionRelief'];
        $this->payableTb = $values['payableTb'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
