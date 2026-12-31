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
     * @var string $priorFourQuartersStart
     */
    #[JsonProperty('priorFourQuartersStart')]
    public string $priorFourQuartersStart;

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
     * @var HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasTerminationRemuneration $terminationRemuneration
     */
    #[JsonProperty('terminationRemuneration')]
    public HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasTerminationRemuneration $terminationRemuneration;

    /**
     * @var int $paternityLeaveDays
     */
    #[JsonProperty('paternityLeaveDays')]
    public int $paternityLeaveDays;

    /**
     * @var int $priorEmployerPaternityLeaveDays
     */
    #[JsonProperty('priorEmployerPaternityLeaveDays')]
    public int $priorEmployerPaternityLeaveDays;

    /**
     * @var int $parentalLeaveDays
     */
    #[JsonProperty('parentalLeaveDays')]
    public int $parentalLeaveDays;

    /**
     * @var int $priorEmployerParentalLeaveDays
     */
    #[JsonProperty('priorEmployerParentalLeaveDays')]
    public int $priorEmployerParentalLeaveDays;

    /**
     * @var bool $tbPayerSite
     */
    #[JsonProperty('tbPayerSite')]
    public bool $tbPayerSite;

    /**
     * @var array<HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasTbPayerBenefitsItem> $tbPayerBenefits
     */
    #[JsonProperty('tbPayerBenefits'), ArrayType([HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasTbPayerBenefitsItem::class])]
    public array $tbPayerBenefits;

    /**
     * @var string $tbPayerDeclaration
     */
    #[JsonProperty('tbPayerDeclaration')]
    public string $tbPayerDeclaration;

    /**
     * @var int $unpaidLeaveOver30Days
     */
    #[JsonProperty('unpaidLeaveOver30Days')]
    public int $unpaidLeaveOver30Days;

    /**
     * @var array<HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasUnpaidLeavePeriodsOver30DaysItem> $unpaidLeavePeriodsOver30Days
     */
    #[JsonProperty('unpaidLeavePeriodsOver30Days'), ArrayType([HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasUnpaidLeavePeriodsOver30DaysItem::class])]
    public array $unpaidLeavePeriodsOver30Days;

    /**
     * @var string $unpaidLeaveOver30Declaration
     */
    #[JsonProperty('unpaidLeaveOver30Declaration')]
    public string $unpaidLeaveOver30Declaration;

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
     *   priorFourQuartersStart: string,
     *   priorFourQuarters: array<HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasPriorFourQuartersItem>,
     *   priorFourQuartersTotalBase: string,
     *   priorFourQuartersInsuredMonths: float,
     *   terminationRemuneration: HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasTerminationRemuneration,
     *   paternityLeaveDays: int,
     *   priorEmployerPaternityLeaveDays: int,
     *   parentalLeaveDays: int,
     *   priorEmployerParentalLeaveDays: int,
     *   tbPayerSite: bool,
     *   tbPayerBenefits: array<HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasTbPayerBenefitsItem>,
     *   tbPayerDeclaration: string,
     *   unpaidLeaveOver30Days: int,
     *   unpaidLeavePeriodsOver30Days: array<HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasUnpaidLeavePeriodsOver30DaysItem>,
     *   unpaidLeaveOver30Declaration: string,
     *   ytdSummary: HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasYtdSummary,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->employer = $values['employer'];
        $this->employee = $values['employee'];
        $this->employment = $values['employment'];
        $this->priorFourQuartersStart = $values['priorFourQuartersStart'];
        $this->priorFourQuarters = $values['priorFourQuarters'];
        $this->priorFourQuartersTotalBase = $values['priorFourQuartersTotalBase'];
        $this->priorFourQuartersInsuredMonths = $values['priorFourQuartersInsuredMonths'];
        $this->terminationRemuneration = $values['terminationRemuneration'];
        $this->paternityLeaveDays = $values['paternityLeaveDays'];
        $this->priorEmployerPaternityLeaveDays = $values['priorEmployerPaternityLeaveDays'];
        $this->parentalLeaveDays = $values['parentalLeaveDays'];
        $this->priorEmployerParentalLeaveDays = $values['priorEmployerParentalLeaveDays'];
        $this->tbPayerSite = $values['tbPayerSite'];
        $this->tbPayerBenefits = $values['tbPayerBenefits'];
        $this->tbPayerDeclaration = $values['tbPayerDeclaration'];
        $this->unpaidLeaveOver30Days = $values['unpaidLeaveOver30Days'];
        $this->unpaidLeavePeriodsOver30Days = $values['unpaidLeavePeriodsOver30Days'];
        $this->unpaidLeaveOver30Declaration = $values['unpaidLeaveOver30Declaration'];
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
