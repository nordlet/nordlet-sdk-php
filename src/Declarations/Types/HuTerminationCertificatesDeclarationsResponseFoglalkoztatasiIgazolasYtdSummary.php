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
     * @var ?string $insurancePeriodStart
     */
    #[JsonProperty('insurancePeriodStart')]
    public ?string $insurancePeriodStart;

    /**
     * @var ?string $insurancePeriodEnd
     */
    #[JsonProperty('insurancePeriodEnd')]
    public ?string $insurancePeriodEnd;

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
     * @var string $otherPeriodContributionBase
     */
    #[JsonProperty('otherPeriodContributionBase')]
    public string $otherPeriodContributionBase;

    /**
     * @var string $otherPeriodWithheldTb
     */
    #[JsonProperty('otherPeriodWithheldTb')]
    public string $otherPeriodWithheldTb;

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
     *   otherPeriodContributionBase: string,
     *   otherPeriodWithheldTb: string,
     *   familyContributionRelief: string,
     *   payableTb: string,
     *   insurancePeriodStart?: ?string,
     *   insurancePeriodEnd?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->taxYear = $values['taxYear'];
        $this->insurancePeriodStart = $values['insurancePeriodStart'] ?? null;
        $this->insurancePeriodEnd = $values['insurancePeriodEnd'] ?? null;
        $this->grossIncome = $values['grossIncome'];
        $this->withheldSzja = $values['withheldSzja'];
        $this->contributionBase = $values['contributionBase'];
        $this->withheldTb = $values['withheldTb'];
        $this->otherPeriodContributionBase = $values['otherPeriodContributionBase'];
        $this->otherPeriodWithheldTb = $values['otherPeriodWithheldTb'];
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
