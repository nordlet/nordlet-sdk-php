<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

class HuTerminationCertificatesDeclarationsResponseNavAdatlap extends JsonSerializableType
{
    /**
     * @var int $taxYear
     */
    #[JsonProperty('taxYear')]
    public int $taxYear;

    /**
     * @var string $combinedTaxBase
     */
    #[JsonProperty('combinedTaxBase')]
    public string $combinedTaxBase;

    /**
     * @var string $wageIncome
     */
    #[JsonProperty('wageIncome')]
    public string $wageIncome;

    /**
     * @var string $otherDependentIncome
     */
    #[JsonProperty('otherDependentIncome')]
    public string $otherDependentIncome;

    /**
     * @var array<string, string> $allowances
     */
    #[JsonProperty('allowances'), ArrayType(['string' => 'string'])]
    public array $allowances;

    /**
     * @var string $totalAllowances
     */
    #[JsonProperty('totalAllowances')]
    public string $totalAllowances;

    /**
     * @var string $taxBase
     */
    #[JsonProperty('taxBase')]
    public string $taxBase;

    /**
     * @var string $withheldSzja
     */
    #[JsonProperty('withheldSzja')]
    public string $withheldSzja;

    /**
     * @param array{
     *   taxYear: int,
     *   combinedTaxBase: string,
     *   wageIncome: string,
     *   otherDependentIncome: string,
     *   allowances: array<string, string>,
     *   totalAllowances: string,
     *   taxBase: string,
     *   withheldSzja: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->taxYear = $values['taxYear'];
        $this->combinedTaxBase = $values['combinedTaxBase'];
        $this->wageIncome = $values['wageIncome'];
        $this->otherDependentIncome = $values['otherDependentIncome'];
        $this->allowances = $values['allowances'];
        $this->totalAllowances = $values['totalAllowances'];
        $this->taxBase = $values['taxBase'];
        $this->withheldSzja = $values['withheldSzja'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
