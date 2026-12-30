<?php

namespace Nordlet\Hr\Requests;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;

class IncapacityCertificatesUpdateHrRequest extends JsonSerializableType
{
    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var ?string $series
     */
    #[JsonProperty('series')]
    public ?string $series;

    /**
     * @var ?string $number
     */
    #[JsonProperty('number')]
    public ?string $number;

    /**
     * @var ?DateTime $fromDate
     */
    #[JsonProperty('fromDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $fromDate;

    /**
     * @var ?DateTime $toDate
     */
    #[JsonProperty('toDate'), Date(Date::TYPE_DATE)]
    public ?DateTime $toDate;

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
     *   id: string,
     *   series?: ?string,
     *   number?: ?string,
     *   fromDate?: ?DateTime,
     *   toDate?: ?DateTime,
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
        $this->id = $values['id'];
        $this->series = $values['series'] ?? null;
        $this->number = $values['number'] ?? null;
        $this->fromDate = $values['fromDate'] ?? null;
        $this->toDate = $values['toDate'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->reason = $values['reason'] ?? null;
        $this->notes = $values['notes'] ?? null;
        $this->referenceBaseOverride = $values['referenceBaseOverride'] ?? null;
        $this->subrogation = $values['subrogation'] ?? null;
        $this->stateBenefitAmount = $values['stateBenefitAmount'] ?? null;
        $this->priorLinkedCertId = $values['priorLinkedCertId'] ?? null;
    }
}
