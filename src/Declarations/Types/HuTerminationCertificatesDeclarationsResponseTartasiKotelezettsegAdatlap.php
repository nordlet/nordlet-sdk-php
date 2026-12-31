<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

class HuTerminationCertificatesDeclarationsResponseTartasiKotelezettsegAdatlap extends JsonSerializableType
{
    /**
     * @var bool $hasObligations
     */
    #[JsonProperty('hasObligations')]
    public bool $hasObligations;

    /**
     * @var int $obligationCount
     */
    #[JsonProperty('obligationCount')]
    public int $obligationCount;

    /**
     * @var array<HuTerminationCertificatesDeclarationsResponseTartasiKotelezettsegAdatlapItemsItem> $items
     */
    #[JsonProperty('items'), ArrayType([HuTerminationCertificatesDeclarationsResponseTartasiKotelezettsegAdatlapItemsItem::class])]
    public array $items;

    /**
     * @var string $declaration
     */
    #[JsonProperty('declaration')]
    public string $declaration;

    /**
     * @param array{
     *   hasObligations: bool,
     *   obligationCount: int,
     *   items: array<HuTerminationCertificatesDeclarationsResponseTartasiKotelezettsegAdatlapItemsItem>,
     *   declaration: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->hasObligations = $values['hasObligations'];
        $this->obligationCount = $values['obligationCount'];
        $this->items = $values['items'];
        $this->declaration = $values['declaration'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
