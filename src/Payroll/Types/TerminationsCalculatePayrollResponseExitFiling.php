<?php

namespace Nordlet\Payroll\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class TerminationsCalculatePayrollResponseExitFiling extends JsonSerializableType
{
    /**
     * @var string $country
     */
    #[JsonProperty('country')]
    public string $country;

    /**
     * @var string $filingName
     */
    #[JsonProperty('filingName')]
    public string $filingName;

    /**
     * @var string $authority
     */
    #[JsonProperty('authority')]
    public string $authority;

    /**
     * @var int $deadlineDays
     */
    #[JsonProperty('deadlineDays')]
    public int $deadlineDays;

    /**
     * @var value-of<TerminationsCalculatePayrollResponseExitFilingDeadlineUnit> $deadlineUnit
     */
    #[JsonProperty('deadlineUnit')]
    public string $deadlineUnit;

    /**
     * @var string $exitCertificate
     */
    #[JsonProperty('exitCertificate')]
    public string $exitCertificate;

    /**
     * @param array{
     *   country: string,
     *   filingName: string,
     *   authority: string,
     *   deadlineDays: int,
     *   deadlineUnit: value-of<TerminationsCalculatePayrollResponseExitFilingDeadlineUnit>,
     *   exitCertificate: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->country = $values['country'];
        $this->filingName = $values['filingName'];
        $this->authority = $values['authority'];
        $this->deadlineDays = $values['deadlineDays'];
        $this->deadlineUnit = $values['deadlineUnit'];
        $this->exitCertificate = $values['exitCertificate'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
