<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class HuTerminationCalculateDeclarationsResponsePeriodsItem extends JsonSerializableType
{
    /**
     * @var value-of<HuTerminationCalculateDeclarationsResponsePeriodsItemKind> $kind
     */
    #[JsonProperty('kind')]
    public string $kind;

    /**
     * @var int $year
     */
    #[JsonProperty('year')]
    public int $year;

    /**
     * @var int $month
     */
    #[JsonProperty('month')]
    public int $month;

    /**
     * @var string $periodFrom
     */
    #[JsonProperty('periodFrom')]
    public string $periodFrom;

    /**
     * @var string $periodTo
     */
    #[JsonProperty('periodTo')]
    public string $periodTo;

    /**
     * @var int $workingDays
     */
    #[JsonProperty('workingDays')]
    public int $workingDays;

    /**
     * @var int $monthWorkingDays
     */
    #[JsonProperty('monthWorkingDays')]
    public int $monthWorkingDays;

    /**
     * @var string $baseSalary
     */
    #[JsonProperty('baseSalary')]
    public string $baseSalary;

    /**
     * @var string $dailySupplement
     */
    #[JsonProperty('dailySupplement')]
    public string $dailySupplement;

    /**
     * @var string $amount
     */
    #[JsonProperty('amount')]
    public string $amount;

    /**
     * @var string $paymentType
     */
    #[JsonProperty('paymentType')]
    public string $paymentType;

    /**
     * @param array{
     *   kind: value-of<HuTerminationCalculateDeclarationsResponsePeriodsItemKind>,
     *   year: int,
     *   month: int,
     *   periodFrom: string,
     *   periodTo: string,
     *   workingDays: int,
     *   monthWorkingDays: int,
     *   baseSalary: string,
     *   dailySupplement: string,
     *   amount: string,
     *   paymentType: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->kind = $values['kind'];
        $this->year = $values['year'];
        $this->month = $values['month'];
        $this->periodFrom = $values['periodFrom'];
        $this->periodTo = $values['periodTo'];
        $this->workingDays = $values['workingDays'];
        $this->monthWorkingDays = $values['monthWorkingDays'];
        $this->baseSalary = $values['baseSalary'];
        $this->dailySupplement = $values['dailySupplement'];
        $this->amount = $values['amount'];
        $this->paymentType = $values['paymentType'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
