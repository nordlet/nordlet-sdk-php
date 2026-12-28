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
     * @var int $insuredMonths
     */
    #[JsonProperty('insuredMonths')]
    public int $insuredMonths;

    /**
     * @param array{
     *   quarter: string,
     *   contributionBase: string,
     *   insuredMonths: int,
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
