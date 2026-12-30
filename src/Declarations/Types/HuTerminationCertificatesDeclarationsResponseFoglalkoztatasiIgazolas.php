<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

class HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolas extends JsonSerializableType
{
    /**
     * @var HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployer $employer
     */
    #[JsonProperty('employer')]
    public HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployer $employer;

    /**
     * @var HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployee $employee
     */
    #[JsonProperty('employee')]
    public HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployee $employee;

    /**
     * @var HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployment $employment
     */
    #[JsonProperty('employment')]
    public HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployment $employment;

    /**
     * @var array<HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasPriorFourQuartersItem> $priorFourQuarters
     */
    #[JsonProperty('priorFourQuarters'), ArrayType([HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasPriorFourQuartersItem::class])]
    public array $priorFourQuarters;

    /**
     * @var string $priorFourQuartersTotalBase
     */
    #[JsonProperty('priorFourQuartersTotalBase')]
    public string $priorFourQuartersTotalBase;

    /**
     * @var float $priorFourQuartersInsuredMonths
     */
    #[JsonProperty('priorFourQuartersInsuredMonths')]
    public float $priorFourQuartersInsuredMonths;

    /**
     * @var int $paternityLeaveDays
     */
    #[JsonProperty('paternityLeaveDays')]
    public int $paternityLeaveDays;

    /**
     * @var int $parentalLeaveDays
     */
    #[JsonProperty('parentalLeaveDays')]
    public int $parentalLeaveDays;

    /**
     * @var int $unpaidLeaveOver30Days
     */
    #[JsonProperty('unpaidLeaveOver30Days')]
    public int $unpaidLeaveOver30Days;

    /**
     * @var HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasYtdSummary $ytdSummary
     */
    #[JsonProperty('ytdSummary')]
    public HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasYtdSummary $ytdSummary;

    /**
     * @param array{
     *   employer: HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployer,
     *   employee: HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployee,
     *   employment: HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasEmployment,
     *   priorFourQuarters: array<HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasPriorFourQuartersItem>,
     *   priorFourQuartersTotalBase: string,
     *   priorFourQuartersInsuredMonths: float,
     *   paternityLeaveDays: int,
     *   parentalLeaveDays: int,
     *   unpaidLeaveOver30Days: int,
     *   ytdSummary: HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasYtdSummary,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->employer = $values['employer'];
        $this->employee = $values['employee'];
        $this->employment = $values['employment'];
        $this->priorFourQuarters = $values['priorFourQuarters'];
        $this->priorFourQuartersTotalBase = $values['priorFourQuartersTotalBase'];
        $this->priorFourQuartersInsuredMonths = $values['priorFourQuartersInsuredMonths'];
        $this->paternityLeaveDays = $values['paternityLeaveDays'];
        $this->parentalLeaveDays = $values['parentalLeaveDays'];
        $this->unpaidLeaveOver30Days = $values['unpaidLeaveOver30Days'];
        $this->ytdSummary = $values['ytdSummary'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
