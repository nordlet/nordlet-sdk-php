<?php

namespace Nordlet\Payroll\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use DateTime;
use Nordlet\Core\Types\Date;

class RunsCreatePayrollRequestLinesItemAdditionsItem extends JsonSerializableType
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
     * @var ?bool $taxable
     */
    #[JsonProperty('taxable')]
    public ?bool $taxable;

    /**
     * @var ?string $paymentType
     */
    #[JsonProperty('paymentType')]
    public ?string $paymentType;

    /**
     * @var ?string $hours
     */
    #[JsonProperty('hours')]
    public ?string $hours;

    /**
     * @var ?DateTime $periodFrom
     */
    #[JsonProperty('periodFrom'), Date(Date::TYPE_DATE)]
    public ?DateTime $periodFrom;

    /**
     * @var ?DateTime $periodTo
     */
    #[JsonProperty('periodTo'), Date(Date::TYPE_DATE)]
    public ?DateTime $periodTo;

    /**
     * @param array{
     *   name: string,
     *   amount: string,
     *   taxable?: ?bool,
     *   paymentType?: ?string,
     *   hours?: ?string,
     *   periodFrom?: ?DateTime,
     *   periodTo?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->amount = $values['amount'];
        $this->taxable = $values['taxable'] ?? null;
        $this->paymentType = $values['paymentType'] ?? null;
        $this->hours = $values['hours'] ?? null;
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
