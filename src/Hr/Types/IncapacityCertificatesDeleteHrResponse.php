<?php

namespace Nordlet\Hr\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class IncapacityCertificatesDeleteHrResponse extends JsonSerializableType
{
    /**
     * @var bool $ok
     */
    #[JsonProperty('ok')]
    public bool $ok;

    /**
     * @param array{
     *   ok: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->ok = $values['ok'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
