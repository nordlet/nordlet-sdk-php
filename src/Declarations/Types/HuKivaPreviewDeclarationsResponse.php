<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

class HuKivaPreviewDeclarationsResponse extends JsonSerializableType
{
    /**
     * @var value-of<HuKivaPreviewDeclarationsResponseKind> $kind
     */
    #[JsonProperty('kind')]
    public string $kind;

    /**
     * @var string $formId
     */
    #[JsonProperty('formId')]
    public string $formId;

    /**
     * @var string $periodStart
     */
    #[JsonProperty('periodStart')]
    public string $periodStart;

    /**
     * @var string $periodEnd
     */
    #[JsonProperty('periodEnd')]
    public string $periodEnd;

    /**
     * @var string $personnelPayments
     */
    #[JsonProperty('personnelPayments')]
    public string $personnelPayments;

    /**
     * @var string $personnelReliefs
     */
    #[JsonProperty('personnelReliefs')]
    public string $personnelReliefs;

    /**
     * @var string $taxBase
     */
    #[JsonProperty('taxBase')]
    public string $taxBase;

    /**
     * @var string $tax
     */
    #[JsonProperty('tax')]
    public string $tax;

    /**
     * @var ?string $advancesPaid
     */
    #[JsonProperty('advancesPaid')]
    public ?string $advancesPaid;

    /**
     * @var ?string $balancePayable
     */
    #[JsonProperty('balancePayable')]
    public ?string $balancePayable;

    /**
     * @var array<string> $warnings
     */
    #[JsonProperty('warnings'), ArrayType(['string'])]
    public array $warnings;

    /**
     * @var string $source
     */
    #[JsonProperty('source')]
    public string $source;

    /**
     * @param array{
     *   kind: value-of<HuKivaPreviewDeclarationsResponseKind>,
     *   formId: string,
     *   periodStart: string,
     *   periodEnd: string,
     *   personnelPayments: string,
     *   personnelReliefs: string,
     *   taxBase: string,
     *   tax: string,
     *   warnings: array<string>,
     *   source: string,
     *   advancesPaid?: ?string,
     *   balancePayable?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->kind = $values['kind'];
        $this->formId = $values['formId'];
        $this->periodStart = $values['periodStart'];
        $this->periodEnd = $values['periodEnd'];
        $this->personnelPayments = $values['personnelPayments'];
        $this->personnelReliefs = $values['personnelReliefs'];
        $this->taxBase = $values['taxBase'];
        $this->tax = $values['tax'];
        $this->advancesPaid = $values['advancesPaid'] ?? null;
        $this->balancePayable = $values['balancePayable'] ?? null;
        $this->warnings = $values['warnings'];
        $this->source = $values['source'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
