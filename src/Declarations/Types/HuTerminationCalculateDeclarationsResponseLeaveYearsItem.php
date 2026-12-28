<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class HuTerminationCalculateDeclarationsResponseLeaveYearsItem extends JsonSerializableType
{
    /**
     * @var int $year
     */
    #[JsonProperty('year')]
    public int $year;

    /**
     * @var int $entitledDaysFullYear
     */
    #[JsonProperty('entitledDaysFullYear')]
    public int $entitledDaysFullYear;

    /**
     * @var int $calendarDaysEmployed
     */
    #[JsonProperty('calendarDaysEmployed')]
    public int $calendarDaysEmployed;

    /**
     * @var int $calendarDaysInYear
     */
    #[JsonProperty('calendarDaysInYear')]
    public int $calendarDaysInYear;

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
     * @var string $unusedDays
     */
    #[JsonProperty('unusedDays')]
    public string $unusedDays;

    /**
     * @var value-of<HuTerminationCalculateDeclarationsResponseLeaveYearsItemSource> $source
     */
    #[JsonProperty('source')]
    public string $source;

    /**
     * @param array{
     *   year: int,
     *   entitledDaysFullYear: int,
     *   calendarDaysEmployed: int,
     *   calendarDaysInYear: int,
     *   proRatedEntitledDays: float,
     *   usedDays: string,
     *   unusedDays: string,
     *   source: value-of<HuTerminationCalculateDeclarationsResponseLeaveYearsItemSource>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->year = $values['year'];
        $this->entitledDaysFullYear = $values['entitledDaysFullYear'];
        $this->calendarDaysEmployed = $values['calendarDaysEmployed'];
        $this->calendarDaysInYear = $values['calendarDaysInYear'];
        $this->proRatedEntitledDays = $values['proRatedEntitledDays'];
        $this->usedDays = $values['usedDays'];
        $this->unusedDays = $values['unusedDays'];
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
