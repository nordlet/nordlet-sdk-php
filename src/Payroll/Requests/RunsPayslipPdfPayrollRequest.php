<?php

namespace Nordlet\Payroll\Requests;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Payroll\Types\RunsPayslipPdfPayrollRequestLocale;

class RunsPayslipPdfPayrollRequest extends JsonSerializableType
{
    /**
     * @var string $runId
     */
    #[JsonProperty('runId')]
    public string $runId;

    /**
     * @var ?string $employeeId
     */
    #[JsonProperty('employeeId')]
    public ?string $employeeId;

    /**
     * @var ?value-of<RunsPayslipPdfPayrollRequestLocale> $locale
     */
    #[JsonProperty('locale')]
    public ?string $locale;

    /**
     * @param array{
     *   runId: string,
     *   employeeId?: ?string,
     *   locale?: ?value-of<RunsPayslipPdfPayrollRequestLocale>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->runId = $values['runId'];
        $this->employeeId = $values['employeeId'] ?? null;
        $this->locale = $values['locale'] ?? null;
    }
}
