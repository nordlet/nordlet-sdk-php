<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

class HuTerminationCertificatesDeclarationsResponseLetiltasiIgazolas extends JsonSerializableType
{
    /**
     * @var bool $hasGarnishments
     */
    #[JsonProperty('hasGarnishments')]
    public bool $hasGarnishments;

    /**
     * @var array<HuTerminationCertificatesDeclarationsResponseLetiltasiIgazolasItemsItem> $items
     */
    #[JsonProperty('items'), ArrayType([HuTerminationCertificatesDeclarationsResponseLetiltasiIgazolasItemsItem::class])]
    public array $items;

    /**
     * @var string $declaration
     */
    #[JsonProperty('declaration')]
    public string $declaration;

    /**
     * @param array{
     *   hasGarnishments: bool,
     *   items: array<HuTerminationCertificatesDeclarationsResponseLetiltasiIgazolasItemsItem>,
     *   declaration: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->hasGarnishments = $values['hasGarnishments'];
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
