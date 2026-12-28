<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class HuTerminationCalculateDeclarationsResponseTaxPreviewComponentsItem extends JsonSerializableType
{
    /**
     * @var string $code
     */
    #[JsonProperty('code')]
    public string $code;

    /**
     * @var value-of<HuTerminationCalculateDeclarationsResponseTaxPreviewComponentsItemKind> $kind
     */
    #[JsonProperty('kind')]
    public string $kind;

    /**
     * @var ?string $base
     */
    #[JsonProperty('base')]
    public ?string $base;

    /**
     * @var ?string $rate
     */
    #[JsonProperty('rate')]
    public ?string $rate;

    /**
     * @var string $amount
     */
    #[JsonProperty('amount')]
    public string $amount;

    /**
     * @var ?string $paymentType
     */
    #[JsonProperty('paymentType')]
    public ?string $paymentType;

    /**
     * @param array{
     *   code: string,
     *   kind: value-of<HuTerminationCalculateDeclarationsResponseTaxPreviewComponentsItemKind>,
     *   amount: string,
     *   base?: ?string,
     *   rate?: ?string,
     *   paymentType?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->code = $values['code'];
        $this->kind = $values['kind'];
        $this->base = $values['base'] ?? null;
        $this->rate = $values['rate'] ?? null;
        $this->amount = $values['amount'];
        $this->paymentType = $values['paymentType'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
