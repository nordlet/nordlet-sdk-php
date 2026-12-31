<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class HuTerminationCertificatesDeclarationsRequestEmployeeDetails extends JsonSerializableType
{
    /**
     * @var ?string $birthName
     */
    #[JsonProperty('birthName')]
    public ?string $birthName;

    /**
     * @var ?string $birthPlace
     */
    #[JsonProperty('birthPlace')]
    public ?string $birthPlace;

    /**
     * @var ?string $motherName
     */
    #[JsonProperty('motherName')]
    public ?string $motherName;

    /**
     * @param array{
     *   birthName?: ?string,
     *   birthPlace?: ?string,
     *   motherName?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->birthName = $values['birthName'] ?? null;
        $this->birthPlace = $values['birthPlace'] ?? null;
        $this->motherName = $values['motherName'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
