<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class HuTerminationCertificatesDeclarationsResponseLetiltasiIgazolasItemsItem extends JsonSerializableType
{
    /**
     * @var string $creditor
     */
    #[JsonProperty('creditor')]
    public string $creditor;

    /**
     * @var ?string $caseNumber
     */
    #[JsonProperty('caseNumber')]
    public ?string $caseNumber;

    /**
     * @var ?string $monthlyAmount
     */
    #[JsonProperty('monthlyAmount')]
    public ?string $monthlyAmount;

    /**
     * @var ?string $remainingAmount
     */
    #[JsonProperty('remainingAmount')]
    public ?string $remainingAmount;

    /**
     * @param array{
     *   creditor: string,
     *   caseNumber?: ?string,
     *   monthlyAmount?: ?string,
     *   remainingAmount?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->creditor = $values['creditor'];
        $this->caseNumber = $values['caseNumber'] ?? null;
        $this->monthlyAmount = $values['monthlyAmount'] ?? null;
        $this->remainingAmount = $values['remainingAmount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
