<?php

namespace Nordlet\Account\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class OauthProvidersAccountResponse extends JsonSerializableType
{
    /**
     * @var bool $google
     */
    #[JsonProperty('google')]
    public bool $google;

    /**
     * @var bool $github
     */
    #[JsonProperty('github')]
    public bool $github;

    /**
     * @param array{
     *   google: bool,
     *   github: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->google = $values['google'];
        $this->github = $values['github'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
