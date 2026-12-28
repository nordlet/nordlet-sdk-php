<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class HuTerminationCertificatesDeclarationsResponseSzabadsagElszamolasYearsItem extends JsonSerializableType
{
    /**
     * @var int $year
     */
    #[JsonProperty('year')]
    public int $year;

    /**
     * @var int $fullYearEntitledDays
     */
    #[JsonProperty('fullYearEntitledDays')]
    public int $fullYearEntitledDays;

    /**
     * @var float $proRatedEntitledDays
     */
    #[JsonProperty('proRatedEntitledDays')]
    public float $proRatedEntitledDays;

    /**
     * @var string $usedDays
     */
    #[JsonProperty('usedDays')]
    public string $usedDays;

    /**
     * @var string $remainingDays
     */
    #[JsonProperty('remainingDays')]
    public string $remainingDays;

    /**
     * @var value-of<HuTerminationCertificatesDeclarationsResponseSzabadsagElszamolasYearsItemSource> $source
     */
    #[JsonProperty('source')]
    public string $source;

    /**
     * @param array{
     *   year: int,
     *   fullYearEntitledDays: int,
     *   proRatedEntitledDays: float,
     *   usedDays: string,
     *   remainingDays: string,
     *   source: value-of<HuTerminationCertificatesDeclarationsResponseSzabadsagElszamolasYearsItemSource>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->year = $values['year'];
        $this->fullYearEntitledDays = $values['fullYearEntitledDays'];
        $this->proRatedEntitledDays = $values['proRatedEntitledDays'];
        $this->usedDays = $values['usedDays'];
        $this->remainingDays = $values['remainingDays'];
        $this->source = $values['source'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
