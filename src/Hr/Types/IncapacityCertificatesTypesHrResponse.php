<?php

namespace Nordlet\Hr\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

class IncapacityCertificatesTypesHrResponse extends JsonSerializableType
{
    /**
     * @var string $countryCode
     */
    #[JsonProperty('countryCode')]
    public string $countryCode;

    /**
     * @var array<IncapacityCertificatesTypesHrResponseTypesItem> $types
     */
    #[JsonProperty('types'), ArrayType([IncapacityCertificatesTypesHrResponseTypesItem::class])]
    public array $types;

    /**
     * @param array{
     *   countryCode: string,
     *   types: array<IncapacityCertificatesTypesHrResponseTypesItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->countryCode = $values['countryCode'];
        $this->types = $values['types'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
