<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;
use Nordlet\Core\Types\ArrayType;

class HuTerminationCalculateDeclarationsResponse extends JsonSerializableType
{
    /**
     * @var string $employeeId
     */
    #[JsonProperty('employeeId')]
    public string $employeeId;

    /**
     * @var string $employeeName
     */
    #[JsonProperty('employeeName')]
    public string $employeeName;

    /**
     * @var string $contractId
     */
    #[JsonProperty('contractId')]
    public string $contractId;

    /**
     * @var string $contractNo
     */
    #[JsonProperty('contractNo')]
    public string $contractNo;

    /**
     * @var value-of<HuTerminationCalculateDeclarationsResponseTerminationType> $terminationType
     */
    #[JsonProperty('terminationType')]
    public string $terminationType;

    /**
     * @var ?string $releaseFrom
     */
    #[JsonProperty('releaseFrom')]
    public ?string $releaseFrom;

    /**
     * @var DateTime $terminationDate
     */
    #[JsonProperty('terminationDate'), Date(Date::TYPE_DATE)]
    public DateTime $terminationDate;

    /**
     * @var DateTime $payDate
     */
    #[JsonProperty('payDate'), Date(Date::TYPE_DATE)]
    public DateTime $payDate;

    /**
     * @var int $payoutYear
     */
    #[JsonProperty('payoutYear')]
    public int $payoutYear;

    /**
     * @var int $payoutMonth
     */
    #[JsonProperty('payoutMonth')]
    public int $payoutMonth;

    /**
     * @var string $dailySupplementAverage
     */
    #[JsonProperty('dailySupplementAverage')]
    public string $dailySupplementAverage;

    /**
     * @var array<HuTerminationCalculateDeclarationsResponsePeriodsItem> $periods
     */
    #[JsonProperty('periods'), ArrayType([HuTerminationCalculateDeclarationsResponsePeriodsItem::class])]
    public array $periods;

    /**
     * @var array<HuTerminationCalculateDeclarationsResponseLeaveYearsItem> $leaveYears
     */
    #[JsonProperty('leaveYears'), ArrayType([HuTerminationCalculateDeclarationsResponseLeaveYearsItem::class])]
    public array $leaveYears;

    /**
     * @var string $totalUnusedLeaveDays
     */
    #[JsonProperty('totalUnusedLeaveDays')]
    public string $totalUnusedLeaveDays;

    /**
     * @var string $leavePayoutDailyRate
     */
    #[JsonProperty('leavePayoutDailyRate')]
    public string $leavePayoutDailyRate;

    /**
     * @var string $leavePayoutAmount
     */
    #[JsonProperty('leavePayoutAmount')]
    public string $leavePayoutAmount;

    /**
     * @var int $severanceMonths
     */
    #[JsonProperty('severanceMonths')]
    public int $severanceMonths;

    /**
     * @var string $severanceAmount
     */
    #[JsonProperty('severanceAmount')]
    public string $severanceAmount;

    /**
     * @var string $gross
     */
    #[JsonProperty('gross')]
    public string $gross;

    /**
     * @var array<HuTerminationCalculateDeclarationsResponseAdditionsItem> $additions
     */
    #[JsonProperty('additions'), ArrayType([HuTerminationCalculateDeclarationsResponseAdditionsItem::class])]
    public array $additions;

    /**
     * @var string $totalGross
     */
    #[JsonProperty('totalGross')]
    public string $totalGross;

    /**
     * @var HuTerminationCalculateDeclarationsResponseTaxPreview $taxPreview
     */
    #[JsonProperty('taxPreview')]
    public HuTerminationCalculateDeclarationsResponseTaxPreview $taxPreview;

    /**
     * @var array<string> $warnings
     */
    #[JsonProperty('warnings'), ArrayType(['string'])]
    public array $warnings;

    /**
     * @var string $source
     */
    #[JsonProperty('source')]
    public string $source;

    /**
     * @param array{
     *   employeeId: string,
     *   employeeName: string,
     *   contractId: string,
     *   contractNo: string,
     *   terminationType: value-of<HuTerminationCalculateDeclarationsResponseTerminationType>,
     *   terminationDate: DateTime,
     *   payDate: DateTime,
     *   payoutYear: int,
     *   payoutMonth: int,
     *   dailySupplementAverage: string,
     *   periods: array<HuTerminationCalculateDeclarationsResponsePeriodsItem>,
     *   leaveYears: array<HuTerminationCalculateDeclarationsResponseLeaveYearsItem>,
     *   totalUnusedLeaveDays: string,
     *   leavePayoutDailyRate: string,
     *   leavePayoutAmount: string,
     *   severanceMonths: int,
     *   severanceAmount: string,
     *   gross: string,
     *   additions: array<HuTerminationCalculateDeclarationsResponseAdditionsItem>,
     *   totalGross: string,
     *   taxPreview: HuTerminationCalculateDeclarationsResponseTaxPreview,
     *   warnings: array<string>,
     *   source: string,
     *   releaseFrom?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->employeeId = $values['employeeId'];
        $this->employeeName = $values['employeeName'];
        $this->contractId = $values['contractId'];
        $this->contractNo = $values['contractNo'];
        $this->terminationType = $values['terminationType'];
        $this->releaseFrom = $values['releaseFrom'] ?? null;
        $this->terminationDate = $values['terminationDate'];
        $this->payDate = $values['payDate'];
        $this->payoutYear = $values['payoutYear'];
        $this->payoutMonth = $values['payoutMonth'];
        $this->dailySupplementAverage = $values['dailySupplementAverage'];
        $this->periods = $values['periods'];
        $this->leaveYears = $values['leaveYears'];
        $this->totalUnusedLeaveDays = $values['totalUnusedLeaveDays'];
        $this->leavePayoutDailyRate = $values['leavePayoutDailyRate'];
        $this->leavePayoutAmount = $values['leavePayoutAmount'];
        $this->severanceMonths = $values['severanceMonths'];
        $this->severanceAmount = $values['severanceAmount'];
        $this->gross = $values['gross'];
        $this->additions = $values['additions'];
        $this->totalGross = $values['totalGross'];
        $this->taxPreview = $values['taxPreview'];
        $this->warnings = $values['warnings'];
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
