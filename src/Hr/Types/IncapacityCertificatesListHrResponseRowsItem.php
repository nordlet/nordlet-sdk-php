<?php

namespace Nordlet\Hr\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;

class IncapacityCertificatesListHrResponseRowsItem extends JsonSerializableType
{
    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $employeeId
     */
    #[JsonProperty('employeeId')]
    public string $employeeId;

    /**
     * @var ?string $series
     */
    #[JsonProperty('series')]
    public ?string $series;

    /**
     * @var string $number
     */
    #[JsonProperty('number')]
    public string $number;

    /**
     * @var DateTime $fromDate
     */
    #[JsonProperty('fromDate'), Date(Date::TYPE_DATE)]
    public DateTime $fromDate;

    /**
     * @var DateTime $toDate
     */
    #[JsonProperty('toDate'), Date(Date::TYPE_DATE)]
    public DateTime $toDate;

    /**
     * @var ?string $type
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $reason
     */
    #[JsonProperty('reason')]
    public ?string $reason;

    /**
     * @var ?string $notes
     */
    #[JsonProperty('notes')]
    public ?string $notes;

    /**
     * @var ?string $referenceBaseOverride
     */
    #[JsonProperty('referenceBaseOverride')]
    public ?string $referenceBaseOverride;

    /**
     * @var bool $subrogation
     */
    #[JsonProperty('subrogation')]
    public bool $subrogation;

    /**
     * @var ?string $stateBenefitAmount
     */
    #[JsonProperty('stateBenefitAmount')]
    public ?string $stateBenefitAmount;

    /**
     * @var ?string $priorLinkedCertId
     */
    #[JsonProperty('priorLinkedCertId')]
    public ?string $priorLinkedCertId;

    /**
     * @param array{
     *   id: string,
     *   employeeId: string,
     *   number: string,
     *   fromDate: DateTime,
     *   toDate: DateTime,
     *   subrogation: bool,
     *   series?: ?string,
     *   type?: ?string,
     *   reason?: ?string,
     *   notes?: ?string,
     *   referenceBaseOverride?: ?string,
     *   stateBenefitAmount?: ?string,
     *   priorLinkedCertId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->employeeId = $values['employeeId'];
        $this->series = $values['series'] ?? null;
        $this->number = $values['number'];
        $this->fromDate = $values['fromDate'];
        $this->toDate = $values['toDate'];
        $this->type = $values['type'] ?? null;
        $this->reason = $values['reason'] ?? null;
        $this->notes = $values['notes'] ?? null;
        $this->referenceBaseOverride = $values['referenceBaseOverride'] ?? null;
        $this->subrogation = $values['subrogation'];
        $this->stateBenefitAmount = $values['stateBenefitAmount'] ?? null;
        $this->priorLinkedCertId = $values['priorLinkedCertId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
