<?php

namespace Nordlet\Payroll\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;
use Nordlet\Core\Types\ArrayType;

class TerminationsCalculatePayrollResponse extends JsonSerializableType
{
    /**
     * @var string $countryCode
     */
    #[JsonProperty('countryCode')]
    public string $countryCode;

    /**
     * @var string $employeeId
     */
    #[JsonProperty('employeeId')]
    public string $employeeId;

    /**
     * @var DateTime $terminationDate
     */
    #[JsonProperty('terminationDate'), Date(Date::TYPE_DATE)]
    public DateTime $terminationDate;

    /**
     * @var string $monthlyBaseSalary
     */
    #[JsonProperty('monthlyBaseSalary')]
    public string $monthlyBaseSalary;

    /**
     * @var string $unusedLeaveDays
     */
    #[JsonProperty('unusedLeaveDays')]
    public string $unusedLeaveDays;

    /**
     * @var string $unusedLeavePayout
     */
    #[JsonProperty('unusedLeavePayout')]
    public string $unusedLeavePayout;

    /**
     * @var string $severanceAmount
     */
    #[JsonProperty('severanceAmount')]
    public string $severanceAmount;

    /**
     * @var string $totalTerminationGross
     */
    #[JsonProperty('totalTerminationGross')]
    public string $totalTerminationGross;

    /**
     * @var ?array<string, string> $countryBreakdown
     */
    #[JsonProperty('countryBreakdown'), ArrayType(['string' => 'string'])]
    public ?array $countryBreakdown;

    /**
     * @var TerminationsCalculatePayrollResponseExitFiling $exitFiling
     */
    #[JsonProperty('exitFiling')]
    public TerminationsCalculatePayrollResponseExitFiling $exitFiling;

    /**
     * @var TerminationsCalculatePayrollResponseExitFilingPayload $exitFilingPayload
     */
    #[JsonProperty('exitFilingPayload')]
    public TerminationsCalculatePayrollResponseExitFilingPayload $exitFilingPayload;

    /**
     * @param array{
     *   countryCode: string,
     *   employeeId: string,
     *   terminationDate: DateTime,
     *   monthlyBaseSalary: string,
     *   unusedLeaveDays: string,
     *   unusedLeavePayout: string,
     *   severanceAmount: string,
     *   totalTerminationGross: string,
     *   exitFiling: TerminationsCalculatePayrollResponseExitFiling,
     *   exitFilingPayload: TerminationsCalculatePayrollResponseExitFilingPayload,
     *   countryBreakdown?: ?array<string, string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->countryCode = $values['countryCode'];
        $this->employeeId = $values['employeeId'];
        $this->terminationDate = $values['terminationDate'];
        $this->monthlyBaseSalary = $values['monthlyBaseSalary'];
        $this->unusedLeaveDays = $values['unusedLeaveDays'];
        $this->unusedLeavePayout = $values['unusedLeavePayout'];
        $this->severanceAmount = $values['severanceAmount'];
        $this->totalTerminationGross = $values['totalTerminationGross'];
        $this->countryBreakdown = $values['countryBreakdown'] ?? null;
        $this->exitFiling = $values['exitFiling'];
        $this->exitFilingPayload = $values['exitFilingPayload'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
