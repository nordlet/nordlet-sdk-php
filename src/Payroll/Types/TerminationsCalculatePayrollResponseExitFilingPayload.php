<?php

namespace Nordlet\Payroll\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class TerminationsCalculatePayrollResponseExitFilingPayload extends JsonSerializableType
{
    /**
     * @var string $country
     */
    #[JsonProperty('country')]
    public string $country;

    /**
     * @var string $formCode
     */
    #[JsonProperty('formCode')]
    public string $formCode;

    /**
     * @var value-of<TerminationsCalculatePayrollResponseExitFilingPayloadFormat> $format
     */
    #[JsonProperty('format')]
    public string $format;

    /**
     * @var string $fileName
     */
    #[JsonProperty('fileName')]
    public string $fileName;

    /**
     * @var string $content
     */
    #[JsonProperty('content')]
    public string $content;

    /**
     * @param array{
     *   country: string,
     *   formCode: string,
     *   format: value-of<TerminationsCalculatePayrollResponseExitFilingPayloadFormat>,
     *   fileName: string,
     *   content: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->country = $values['country'];
        $this->formCode = $values['formCode'];
        $this->format = $values['format'];
        $this->fileName = $values['fileName'];
        $this->content = $values['content'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
