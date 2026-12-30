<?php

namespace Nordlet\Hr\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class IncapacityCertificatesTypesHrResponseTypesItem extends JsonSerializableType
{
    /**
     * @var string $code
     */
    #[JsonProperty('code')]
    public string $code;

    /**
     * @var string $label
     */
    #[JsonProperty('label')]
    public string $label;

    /**
     * @var string $employerPayRate
     */
    #[JsonProperty('employerPayRate')]
    public string $employerPayRate;

    /**
     * @var ?string $reportingCode
     */
    #[JsonProperty('reportingCode')]
    public ?string $reportingCode;

    /**
     * @var bool $reducesInsuredMonths
     */
    #[JsonProperty('reducesInsuredMonths')]
    public bool $reducesInsuredMonths;

    /**
     * @param array{
     *   code: string,
     *   label: string,
     *   employerPayRate: string,
     *   reducesInsuredMonths: bool,
     *   reportingCode?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->code = $values['code'];
        $this->label = $values['label'];
        $this->employerPayRate = $values['employerPayRate'];
        $this->reportingCode = $values['reportingCode'] ?? null;
        $this->reducesInsuredMonths = $values['reducesInsuredMonths'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
