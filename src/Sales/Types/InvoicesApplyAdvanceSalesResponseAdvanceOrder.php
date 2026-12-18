<?php

namespace Nordlet\Sales\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\ArrayType;

/**
 * The order or contract an advance invoice is paid for: each line with the name of the goods or services, its net value and VAT, and the VAT type or rate, in the currency of the advance invoice. The Polish KSeF FA(3) file of an advance invoice writes it as the Zamowienie element (VAT Act art. 106f ust. 1 pkt 4). Only on an advance invoice (422).
 */
class InvoicesApplyAdvanceSalesResponseAdvanceOrder extends JsonSerializableType
{
    /**
     * @var array<InvoicesApplyAdvanceSalesResponseAdvanceOrderLinesItem> $lines
     */
    #[JsonProperty('lines'), ArrayType([InvoicesApplyAdvanceSalesResponseAdvanceOrderLinesItem::class])]
    public array $lines;

    /**
     * @param array{
     *   lines: array<InvoicesApplyAdvanceSalesResponseAdvanceOrderLinesItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->lines = $values['lines'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
