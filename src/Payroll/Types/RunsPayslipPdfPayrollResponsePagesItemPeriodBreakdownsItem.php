<?php

namespace Nordlet\Payroll\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

class RunsPayslipPdfPayrollResponsePagesItemPeriodBreakdownsItem extends JsonSerializableType
{
    /**
     * @var string $period
     */
    #[JsonProperty('period')]
    public string $period;

    /**
     * @var string $periodFrom
     */
    #[JsonProperty('periodFrom')]
    public string $periodFrom;

    /**
     * @var string $periodTo
     */
    #[JsonProperty('periodTo')]
    public string $periodTo;

    /**
     * @var string $gross
     */
    #[JsonProperty('gross')]
    public string $gross;

    /**
     * @var string $taxableGross
     */
    #[JsonProperty('taxableGross')]
    public string $taxableGross;

    /**
     * @var string $nonTaxableAdditions
     */
    #[JsonProperty('nonTaxableAdditions')]
    public string $nonTaxableAdditions;

    /**
     * @var string $incomeTax
     */
    #[JsonProperty('incomeTax')]
    public string $incomeTax;

    /**
     * @var string $employeeContributions
     */
    #[JsonProperty('employeeContributions')]
    public string $employeeContributions;

    /**
     * @var string $employerContributions
     */
    #[JsonProperty('employerContributions')]
    public string $employerContributions;

    /**
     * @var string $postTaxDeductions
     */
    #[JsonProperty('postTaxDeductions')]
    public string $postTaxDeductions;

    /**
     * @var string $net
     */
    #[JsonProperty('net')]
    public string $net;

    /**
     * @var array<RunsPayslipPdfPayrollResponsePagesItemPeriodBreakdownsItemItemsItem> $items
     */
    #[JsonProperty('items'), ArrayType([RunsPayslipPdfPayrollResponsePagesItemPeriodBreakdownsItemItemsItem::class])]
    public array $items;

    /**
     * @param array{
     *   period: string,
     *   periodFrom: string,
     *   periodTo: string,
     *   gross: string,
     *   taxableGross: string,
     *   nonTaxableAdditions: string,
     *   incomeTax: string,
     *   employeeContributions: string,
     *   employerContributions: string,
     *   postTaxDeductions: string,
     *   net: string,
     *   items: array<RunsPayslipPdfPayrollResponsePagesItemPeriodBreakdownsItemItemsItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->period = $values['period'];
        $this->periodFrom = $values['periodFrom'];
        $this->periodTo = $values['periodTo'];
        $this->gross = $values['gross'];
        $this->taxableGross = $values['taxableGross'];
        $this->nonTaxableAdditions = $values['nonTaxableAdditions'];
        $this->incomeTax = $values['incomeTax'];
        $this->employeeContributions = $values['employeeContributions'];
        $this->employerContributions = $values['employerContributions'];
        $this->postTaxDeductions = $values['postTaxDeductions'];
        $this->net = $values['net'];
        $this->items = $values['items'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
