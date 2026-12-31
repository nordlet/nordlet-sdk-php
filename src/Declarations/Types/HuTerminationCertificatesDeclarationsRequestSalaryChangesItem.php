<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use DateTime;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\Date;

class HuTerminationCertificatesDeclarationsRequestSalaryChangesItem extends JsonSerializableType
{
    /**
     * @var DateTime $effectiveFrom
     */
    #[JsonProperty('effectiveFrom'), Date(Date::TYPE_DATE)]
    public DateTime $effectiveFrom;

    /**
     * @var string $baseSalary
     */
    #[JsonProperty('baseSalary')]
    public string $baseSalary;

    /**
     * @param array{
     *   effectiveFrom: DateTime,
     *   baseSalary: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->effectiveFrom = $values['effectiveFrom'];
        $this->baseSalary = $values['baseSalary'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
