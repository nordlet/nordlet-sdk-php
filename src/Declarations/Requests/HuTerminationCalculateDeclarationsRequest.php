<?php

namespace Nordlet\Declarations\Requests;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Declarations\Types\HuTerminationCalculateDeclarationsRequestTerminationType;
use DateTime;
use Nordlet\Core\Types\Date;
use Nordlet\Declarations\Types\HuTerminationCalculateDeclarationsRequestSalaryChangesItem;
use Nordlet\Core\Types\ArrayType;

class HuTerminationCalculateDeclarationsRequest extends JsonSerializableType
{
    /**
     * @var string $employeeId
     */
    #[JsonProperty('employeeId')]
    public string $employeeId;

    /**
     * @var ?value-of<HuTerminationCalculateDeclarationsRequestTerminationType> $terminationType
     */
    #[JsonProperty('terminationType')]
    public ?string $terminationType;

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
     * @var ?DateTime $noticeDate
     */
    #[JsonProperty('noticeDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $noticeDate;

    /**
     * @var ?DateTime $releaseFrom
     */
    #[JsonProperty('releaseFrom'), Date(Date::TYPE_DATE)]
    public ?DateTime $releaseFrom;

    /**
     * @var ?array<HuTerminationCalculateDeclarationsRequestSalaryChangesItem> $salaryChanges
     */
    #[JsonProperty('salaryChanges'), ArrayType([HuTerminationCalculateDeclarationsRequestSalaryChangesItem::class])]
    public ?array $salaryChanges;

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
     * @var ?int $severanceMonths
     */
    #[JsonProperty('severanceMonths')]
    public ?int $severanceMonths;

    /**
     * @var ?bool $includeWorkedPeriod
     */
    #[JsonProperty('includeWorkedPeriod')]
    public ?bool $includeWorkedPeriod;

    /**
     * @param array{
     *   employeeId: string,
     *   terminationDate: DateTime,
     *   payDate: DateTime,
     *   terminationType?: ?value-of<HuTerminationCalculateDeclarationsRequestTerminationType>,
     *   noticeDate?: ?DateTime,
     *   releaseFrom?: ?DateTime,
     *   salaryChanges?: ?array<HuTerminationCalculateDeclarationsRequestSalaryChangesItem>,
     *   childrenUnder16?: ?int,
     *   disabledChildren?: ?int,
     *   severanceMonths?: ?int,
     *   includeWorkedPeriod?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->employeeId = $values['employeeId'];
        $this->terminationType = $values['terminationType'] ?? null;
        $this->terminationDate = $values['terminationDate'];
        $this->payDate = $values['payDate'];
        $this->noticeDate = $values['noticeDate'] ?? null;
        $this->releaseFrom = $values['releaseFrom'] ?? null;
        $this->salaryChanges = $values['salaryChanges'] ?? null;
        $this->childrenUnder16 = $values['childrenUnder16'] ?? null;
        $this->disabledChildren = $values['disabledChildren'] ?? null;
        $this->severanceMonths = $values['severanceMonths'] ?? null;
        $this->includeWorkedPeriod = $values['includeWorkedPeriod'] ?? null;
    }
}
