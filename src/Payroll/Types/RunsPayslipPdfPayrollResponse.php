<?php

namespace Nordlet\Payroll\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

class RunsPayslipPdfPayrollResponse extends JsonSerializableType
{
    /**
     * @var string $fileName
     */
    #[JsonProperty('fileName')]
    public string $fileName;

    /**
     * @var value-of<RunsPayslipPdfPayrollResponseContentType> $contentType
     */
    #[JsonProperty('contentType')]
    public string $contentType;

    /**
     * @var string $data Base64-encoded PDF document
     */
    #[JsonProperty('data')]
    public string $data;

    /**
     * @var value-of<RunsPayslipPdfPayrollResponseStatus> $status
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var int $employeeCount
     */
    #[JsonProperty('employeeCount')]
    public int $employeeCount;

    /**
     * @var array<RunsPayslipPdfPayrollResponsePagesItem> $pages
     */
    #[JsonProperty('pages'), ArrayType([RunsPayslipPdfPayrollResponsePagesItem::class])]
    public array $pages;

    /**
     * @param array{
     *   fileName: string,
     *   contentType: value-of<RunsPayslipPdfPayrollResponseContentType>,
     *   data: string,
     *   status: value-of<RunsPayslipPdfPayrollResponseStatus>,
     *   employeeCount: int,
     *   pages: array<RunsPayslipPdfPayrollResponsePagesItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->fileName = $values['fileName'];
        $this->contentType = $values['contentType'];
        $this->data = $values['data'];
        $this->status = $values['status'];
        $this->employeeCount = $values['employeeCount'];
        $this->pages = $values['pages'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
