<?php

namespace Nordlet\Declarations\Requests;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;
use Nordlet\Declarations\Types\HuTerminationCertificatesDeclarationsRequestTerminationType;
use Nordlet\Declarations\Types\HuTerminationCertificatesDeclarationsRequestSalaryChangesItem;
use Nordlet\Core\Types\ArrayType;
use Nordlet\Declarations\Types\HuTerminationCertificatesDeclarationsRequestPredecessorEmployer;
use Nordlet\Declarations\Types\HuTerminationCertificatesDeclarationsRequestEmployeeDetails;
use Nordlet\Declarations\Types\HuTerminationCertificatesDeclarationsRequestOtherEntitlementsItem;
use Nordlet\Declarations\Types\HuTerminationCertificatesDeclarationsRequestTbPayerBenefitsItem;
use Nordlet\Declarations\Types\HuTerminationCertificatesDeclarationsRequestUnpaidLeavePeriodsOver30DaysItem;
use Nordlet\Declarations\Types\HuTerminationCertificatesDeclarationsRequestGarnishmentsItem;
use Nordlet\Declarations\Types\HuTerminationCertificatesDeclarationsRequestCourtMaintenanceObligationsItem;

class HuTerminationCertificatesDeclarationsRequest extends JsonSerializableType
{
    /**
     * @var string $employeeId
     */
    #[JsonProperty('employeeId')]
    public string $employeeId;

    /**
     * @var ?DateTime $terminationDate
     */
    #[JsonProperty('terminationDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $terminationDate;

    /**
     * @var ?value-of<HuTerminationCertificatesDeclarationsRequestTerminationType> $terminationType
     */
    #[JsonProperty('terminationType')]
    public ?string $terminationType;

    /**
     * @var ?int $taxYear
     */
    #[JsonProperty('taxYear')]
    public ?int $taxYear;

    /**
     * @var ?array<HuTerminationCertificatesDeclarationsRequestSalaryChangesItem> $salaryChanges
     */
    #[JsonProperty('salaryChanges'), ArrayType([HuTerminationCertificatesDeclarationsRequestSalaryChangesItem::class])]
    public ?array $salaryChanges;

    /**
     * @var ?string $employerTeaorCode
     */
    #[JsonProperty('employerTeaorCode')]
    public ?string $employerTeaorCode;

    /**
     * @var ?HuTerminationCertificatesDeclarationsRequestPredecessorEmployer $predecessorEmployer
     */
    #[JsonProperty('predecessorEmployer')]
    public ?HuTerminationCertificatesDeclarationsRequestPredecessorEmployer $predecessorEmployer;

    /**
     * @var ?HuTerminationCertificatesDeclarationsRequestEmployeeDetails $employeeDetails
     */
    #[JsonProperty('employeeDetails')]
    public ?HuTerminationCertificatesDeclarationsRequestEmployeeDetails $employeeDetails;

    /**
     * @var ?string $terminationWage
     */
    #[JsonProperty('terminationWage')]
    public ?string $terminationWage;

    /**
     * @var ?string $absenceFee
     */
    #[JsonProperty('absenceFee')]
    public ?string $absenceFee;

    /**
     * @var ?array<HuTerminationCertificatesDeclarationsRequestOtherEntitlementsItem> $otherEntitlements
     */
    #[JsonProperty('otherEntitlements'), ArrayType([HuTerminationCertificatesDeclarationsRequestOtherEntitlementsItem::class])]
    public ?array $otherEntitlements;

    /**
     * @var ?string $severanceAmount
     */
    #[JsonProperty('severanceAmount')]
    public ?string $severanceAmount;

    /**
     * @var ?int $childrenUnder16
     */
    #[JsonProperty('childrenUnder16')]
    public ?int $childrenUnder16;

    /**
     * @var ?int $disabledChildren
     */
    #[JsonProperty('disabledChildren')]
    public ?int $disabledChildren;

    /**
     * @var ?int $paternityLeaveDays
     */
    #[JsonProperty('paternityLeaveDays')]
    public ?int $paternityLeaveDays;

    /**
     * @var ?int $priorEmployerPaternityLeaveDays
     */
    #[JsonProperty('priorEmployerPaternityLeaveDays')]
    public ?int $priorEmployerPaternityLeaveDays;

    /**
     * @var ?int $parentalLeaveDays
     */
    #[JsonProperty('parentalLeaveDays')]
    public ?int $parentalLeaveDays;

    /**
     * @var ?int $priorEmployerParentalLeaveDays
     */
    #[JsonProperty('priorEmployerParentalLeaveDays')]
    public ?int $priorEmployerParentalLeaveDays;

    /**
     * @var ?bool $tbPayerSite
     */
    #[JsonProperty('tbPayerSite')]
    public ?bool $tbPayerSite;

    /**
     * @var ?array<HuTerminationCertificatesDeclarationsRequestTbPayerBenefitsItem> $tbPayerBenefits
     */
    #[JsonProperty('tbPayerBenefits'), ArrayType([HuTerminationCertificatesDeclarationsRequestTbPayerBenefitsItem::class])]
    public ?array $tbPayerBenefits;

    /**
     * @var ?int $unpaidLeaveOver30Days
     */
    #[JsonProperty('unpaidLeaveOver30Days')]
    public ?int $unpaidLeaveOver30Days;

    /**
     * @var ?array<HuTerminationCertificatesDeclarationsRequestUnpaidLeavePeriodsOver30DaysItem> $unpaidLeavePeriodsOver30Days
     */
    #[JsonProperty('unpaidLeavePeriodsOver30Days'), ArrayType([HuTerminationCertificatesDeclarationsRequestUnpaidLeavePeriodsOver30DaysItem::class])]
    public ?array $unpaidLeavePeriodsOver30Days;

    /**
     * @var ?array<HuTerminationCertificatesDeclarationsRequestGarnishmentsItem> $garnishments
     */
    #[JsonProperty('garnishments'), ArrayType([HuTerminationCertificatesDeclarationsRequestGarnishmentsItem::class])]
    public ?array $garnishments;

    /**
     * @var ?array<HuTerminationCertificatesDeclarationsRequestCourtMaintenanceObligationsItem> $courtMaintenanceObligations
     */
    #[JsonProperty('courtMaintenanceObligations'), ArrayType([HuTerminationCertificatesDeclarationsRequestCourtMaintenanceObligationsItem::class])]
    public ?array $courtMaintenanceObligations;

    /**
     * @var ?bool $includeHtml
     */
    #[JsonProperty('includeHtml')]
    public ?bool $includeHtml;

    /**
     * @param array{
     *   employeeId: string,
     *   terminationDate?: ?DateTime,
     *   terminationType?: ?value-of<HuTerminationCertificatesDeclarationsRequestTerminationType>,
     *   taxYear?: ?int,
     *   salaryChanges?: ?array<HuTerminationCertificatesDeclarationsRequestSalaryChangesItem>,
     *   employerTeaorCode?: ?string,
     *   predecessorEmployer?: ?HuTerminationCertificatesDeclarationsRequestPredecessorEmployer,
     *   employeeDetails?: ?HuTerminationCertificatesDeclarationsRequestEmployeeDetails,
     *   terminationWage?: ?string,
     *   absenceFee?: ?string,
     *   otherEntitlements?: ?array<HuTerminationCertificatesDeclarationsRequestOtherEntitlementsItem>,
     *   severanceAmount?: ?string,
     *   childrenUnder16?: ?int,
     *   disabledChildren?: ?int,
     *   paternityLeaveDays?: ?int,
     *   priorEmployerPaternityLeaveDays?: ?int,
     *   parentalLeaveDays?: ?int,
     *   priorEmployerParentalLeaveDays?: ?int,
     *   tbPayerSite?: ?bool,
     *   tbPayerBenefits?: ?array<HuTerminationCertificatesDeclarationsRequestTbPayerBenefitsItem>,
     *   unpaidLeaveOver30Days?: ?int,
     *   unpaidLeavePeriodsOver30Days?: ?array<HuTerminationCertificatesDeclarationsRequestUnpaidLeavePeriodsOver30DaysItem>,
     *   garnishments?: ?array<HuTerminationCertificatesDeclarationsRequestGarnishmentsItem>,
     *   courtMaintenanceObligations?: ?array<HuTerminationCertificatesDeclarationsRequestCourtMaintenanceObligationsItem>,
     *   includeHtml?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->employeeId = $values['employeeId'];
        $this->terminationDate = $values['terminationDate'] ?? null;
        $this->terminationType = $values['terminationType'] ?? null;
        $this->taxYear = $values['taxYear'] ?? null;
        $this->salaryChanges = $values['salaryChanges'] ?? null;
        $this->employerTeaorCode = $values['employerTeaorCode'] ?? null;
        $this->predecessorEmployer = $values['predecessorEmployer'] ?? null;
        $this->employeeDetails = $values['employeeDetails'] ?? null;
        $this->terminationWage = $values['terminationWage'] ?? null;
        $this->absenceFee = $values['absenceFee'] ?? null;
        $this->otherEntitlements = $values['otherEntitlements'] ?? null;
        $this->severanceAmount = $values['severanceAmount'] ?? null;
        $this->childrenUnder16 = $values['childrenUnder16'] ?? null;
        $this->disabledChildren = $values['disabledChildren'] ?? null;
        $this->paternityLeaveDays = $values['paternityLeaveDays'] ?? null;
        $this->priorEmployerPaternityLeaveDays = $values['priorEmployerPaternityLeaveDays'] ?? null;
        $this->parentalLeaveDays = $values['parentalLeaveDays'] ?? null;
        $this->priorEmployerParentalLeaveDays = $values['priorEmployerParentalLeaveDays'] ?? null;
        $this->tbPayerSite = $values['tbPayerSite'] ?? null;
        $this->tbPayerBenefits = $values['tbPayerBenefits'] ?? null;
        $this->unpaidLeaveOver30Days = $values['unpaidLeaveOver30Days'] ?? null;
        $this->unpaidLeavePeriodsOver30Days = $values['unpaidLeavePeriodsOver30Days'] ?? null;
        $this->garnishments = $values['garnishments'] ?? null;
        $this->courtMaintenanceObligations = $values['courtMaintenanceObligations'] ?? null;
        $this->includeHtml = $values['includeHtml'] ?? null;
    }
}
