<?php

namespace Nordlet\Payroll\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

class RunsPayslipPdfPayrollResponsePagesItem extends JsonSerializableType
{
    /**
     * @var string $employeeId
     */
    #[JsonProperty('employeeId')]
    public string $employeeId;

    /**
     * @var string $employeeName
     */
    #[JsonProperty('employeeName')]
    public string $employeeName;

    /**
     * @var array<RunsPayslipPdfPayrollResponsePagesItemPeriodBreakdownsItem> $periodBreakdowns
     */
    #[JsonProperty('periodBreakdowns'), ArrayType([RunsPayslipPdfPayrollResponsePagesItemPeriodBreakdownsItem::class])]
    public array $periodBreakdowns;

    /**
     * @param array{
     *   employeeId: string,
     *   employeeName: string,
     *   periodBreakdowns: array<RunsPayslipPdfPayrollResponsePagesItemPeriodBreakdownsItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->employeeId = $values['employeeId'];
        $this->employeeName = $values['employeeName'];
        $this->periodBreakdowns = $values['periodBreakdowns'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
