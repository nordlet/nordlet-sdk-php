<?php

namespace Nordlet\Payroll\Requests;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;

class TerminationsCalculatePayrollRequest extends JsonSerializableType
{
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
     * @var ?string $unusedLeaveDays
     */
    #[JsonProperty('unusedLeaveDays')]
    public ?string $unusedLeaveDays;

    /**
     * @var ?string $leaveDivisorDays
     */
    #[JsonProperty('leaveDivisorDays')]
    public ?string $leaveDivisorDays;

    /**
     * @var ?string $severanceAmount
     */
    #[JsonProperty('severanceAmount')]
    public ?string $severanceAmount;

    /**
     * @var ?int $unworkedNoticeDays
     */
    #[JsonProperty('unworkedNoticeDays')]
    public ?int $unworkedNoticeDays;

    /**
     * @var ?int $payPeriodDays
     */
    #[JsonProperty('payPeriodDays')]
    public ?int $payPeriodDays;

    /**
     * @var ?string $statutoryRedundancyPay
     */
    #[JsonProperty('statutoryRedundancyPay')]
    public ?string $statutoryRedundancyPay;

    /**
     * @var ?string $yearsOfService
     */
    #[JsonProperty('yearsOfService')]
    public ?string $yearsOfService;

    /**
     * @var ?string $priorYearHolidayBase
     */
    #[JsonProperty('priorYearHolidayBase')]
    public ?string $priorYearHolidayBase;

    /**
     * @var ?string $currentYearHolidayBase
     */
    #[JsonProperty('currentYearHolidayBase')]
    public ?string $currentYearHolidayBase;

    /**
     * @var ?string $ytdSocialSecurityWages
     */
    #[JsonProperty('ytdSocialSecurityWages')]
    public ?string $ytdSocialSecurityWages;

    /**
     * @param array{
     *   employeeId: string,
     *   terminationDate: DateTime,
     *   unusedLeaveDays?: ?string,
     *   leaveDivisorDays?: ?string,
     *   severanceAmount?: ?string,
     *   unworkedNoticeDays?: ?int,
     *   payPeriodDays?: ?int,
     *   statutoryRedundancyPay?: ?string,
     *   yearsOfService?: ?string,
     *   priorYearHolidayBase?: ?string,
     *   currentYearHolidayBase?: ?string,
     *   ytdSocialSecurityWages?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->employeeId = $values['employeeId'];
        $this->terminationDate = $values['terminationDate'];
        $this->unusedLeaveDays = $values['unusedLeaveDays'] ?? null;
        $this->leaveDivisorDays = $values['leaveDivisorDays'] ?? null;
        $this->severanceAmount = $values['severanceAmount'] ?? null;
        $this->unworkedNoticeDays = $values['unworkedNoticeDays'] ?? null;
        $this->payPeriodDays = $values['payPeriodDays'] ?? null;
        $this->statutoryRedundancyPay = $values['statutoryRedundancyPay'] ?? null;
        $this->yearsOfService = $values['yearsOfService'] ?? null;
        $this->priorYearHolidayBase = $values['priorYearHolidayBase'] ?? null;
        $this->currentYearHolidayBase = $values['currentYearHolidayBase'] ?? null;
        $this->ytdSocialSecurityWages = $values['ytdSocialSecurityWages'] ?? null;
    }
}
