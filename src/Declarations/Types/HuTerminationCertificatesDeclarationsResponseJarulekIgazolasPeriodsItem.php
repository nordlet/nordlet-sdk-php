<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class HuTerminationCertificatesDeclarationsResponseJarulekIgazolasPeriodsItem extends JsonSerializableType
{
    /**
     * @var string $from
     */
    #[JsonProperty('from')]
    public string $from;

    /**
     * @var string $to
     */
    #[JsonProperty('to')]
    public string $to;

    /**
     * @var string $contributionBase
     */
    #[JsonProperty('contributionBase')]
    public string $contributionBase;

    /**
     * @var string $contributionWithheld
     */
    #[JsonProperty('contributionWithheld')]
    public string $contributionWithheld;

    /**
     * @var string $familyContributionRelief
     */
    #[JsonProperty('familyContributionRelief')]
    public string $familyContributionRelief;

    /**
     * @var string $contributionPayable
     */
    #[JsonProperty('contributionPayable')]
    public string $contributionPayable;

    /**
     * @param array{
     *   from: string,
     *   to: string,
     *   contributionBase: string,
     *   contributionWithheld: string,
     *   familyContributionRelief: string,
     *   contributionPayable: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->from = $values['from'];
        $this->to = $values['to'];
        $this->contributionBase = $values['contributionBase'];
        $this->contributionWithheld = $values['contributionWithheld'];
        $this->familyContributionRelief = $values['familyContributionRelief'];
        $this->contributionPayable = $values['contributionPayable'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
