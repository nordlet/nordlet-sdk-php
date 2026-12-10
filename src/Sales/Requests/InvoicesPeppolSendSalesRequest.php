<?php

namespace Nordlet\Sales\Requests;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class InvoicesPeppolSendSalesRequest extends JsonSerializableType
{
    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var ?string $expectedSha256 The `sha256` that `sales/invoices/peppol-xml` returned for the approved file, as 64 hexadecimal characters
     */
    #[JsonProperty('expectedSha256')]
    public ?string $expectedSha256;

    /**
     * @param array{
     *   id: string,
     *   expectedSha256?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->expectedSha256 = $values['expectedSha256'] ?? null;
    }
}
