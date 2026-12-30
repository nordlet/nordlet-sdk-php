<?php

namespace Nordlet\Hr\Requests;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;

class IncapacityCertificatesCreateHrRequest extends JsonSerializableType
{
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
     * @var ?bool $subrogation
     */
    #[JsonProperty('subrogation')]
    public ?bool $subrogation;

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
     *   employeeId: string,
     *   number: string,
     *   fromDate: DateTime,
     *   toDate: DateTime,
     *   series?: ?string,
     *   type?: ?string,
     *   reason?: ?string,
     *   notes?: ?string,
     *   referenceBaseOverride?: ?string,
     *   subrogation?: ?bool,
     *   stateBenefitAmount?: ?string,
     *   priorLinkedCertId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->employeeId = $values['employeeId'];
        $this->series = $values['series'] ?? null;
        $this->number = $values['number'];
        $this->fromDate = $values['fromDate'];
        $this->toDate = $values['toDate'];
        $this->type = $values['type'] ?? null;
        $this->reason = $values['reason'] ?? null;
        $this->notes = $values['notes'] ?? null;
        $this->referenceBaseOverride = $values['referenceBaseOverride'] ?? null;
        $this->subrogation = $values['subrogation'] ?? null;
        $this->stateBenefitAmount = $values['stateBenefitAmount'] ?? null;
        $this->priorLinkedCertId = $values['priorLinkedCertId'] ?? null;
    }
}
