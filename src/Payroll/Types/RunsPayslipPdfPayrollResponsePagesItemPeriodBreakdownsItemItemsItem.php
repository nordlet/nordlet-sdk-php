<?php

namespace Nordlet\Payroll\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class RunsPayslipPdfPayrollResponsePagesItemPeriodBreakdownsItemItemsItem extends JsonSerializableType
{
    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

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
     * @var bool $taxable
     */
    #[JsonProperty('taxable')]
    public bool $taxable;

    /**
     * @var string $amount
     */
    #[JsonProperty('amount')]
    public string $amount;

    /**
     * @param array{
     *   name: string,
     *   taxable: bool,
     *   amount: string,
     *   paymentType?: ?string,
     *   periodFrom?: ?string,
     *   periodTo?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->paymentType = $values['paymentType'] ?? null;
        $this->periodFrom = $values['periodFrom'] ?? null;
        $this->periodTo = $values['periodTo'] ?? null;
        $this->taxable = $values['taxable'];
        $this->amount = $values['amount'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
