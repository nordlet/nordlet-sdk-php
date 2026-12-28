<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

class HuTerminationCertificatesDeclarationsResponseSzabadsagElszamolas extends JsonSerializableType
{
    /**
     * @var array<HuTerminationCertificatesDeclarationsResponseSzabadsagElszamolasYearsItem> $years
     */
    #[JsonProperty('years'), ArrayType([HuTerminationCertificatesDeclarationsResponseSzabadsagElszamolasYearsItem::class])]
    public array $years;

    /**
     * @var string $totalRemainingDays
     */
    #[JsonProperty('totalRemainingDays')]
    public string $totalRemainingDays;

    /**
     * @param array{
     *   years: array<HuTerminationCertificatesDeclarationsResponseSzabadsagElszamolasYearsItem>,
     *   totalRemainingDays: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->years = $values['years'];
        $this->totalRemainingDays = $values['totalRemainingDays'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
