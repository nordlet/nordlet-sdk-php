<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class HuTerminationCertificatesDeclarationsResponseFoglalkoztatasiIgazolasPriorFourQuartersItem extends JsonSerializableType
{
    /**
     * @var string $quarter
     */
    #[JsonProperty('quarter')]
    public string $quarter;

    /**
     * @var string $contributionBase
     */
    #[JsonProperty('contributionBase')]
    public string $contributionBase;

    /**
     * @var float $insuredMonths
     */
    #[JsonProperty('insuredMonths')]
    public float $insuredMonths;

    /**
     * @param array{
     *   quarter: string,
     *   contributionBase: string,
     *   insuredMonths: float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->quarter = $values['quarter'];
        $this->contributionBase = $values['contributionBase'];
        $this->insuredMonths = $values['insuredMonths'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
