<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class HuTerminationCalculateDeclarationsResponseAdditionsItem extends JsonSerializableType
{
    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var string $amount
     */
    #[JsonProperty('amount')]
    public string $amount;

    /**
     * @var bool $taxable
     */
    #[JsonProperty('taxable')]
    public bool $taxable;

    /**
     * @var ?string $paymentType
     */
    #[JsonProperty('paymentType')]
    public ?string $paymentType;

    /**
     * @var ?string $periodFrom
     */
    #[JsonProperty('periodFrom')]
    public ?string $periodFrom;

    /**
     * @var ?string $periodTo
     */
    #[JsonProperty('periodTo')]
    public ?string $periodTo;

    /**
     * @param array{
     *   name: string,
     *   amount: string,
     *   taxable: bool,
     *   paymentType?: ?string,
     *   periodFrom?: ?string,
     *   periodTo?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->amount = $values['amount'];
        $this->taxable = $values['taxable'];
        $this->paymentType = $values['paymentType'] ?? null;
        $this->periodFrom = $values['periodFrom'] ?? null;
        $this->periodTo = $values['periodTo'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
