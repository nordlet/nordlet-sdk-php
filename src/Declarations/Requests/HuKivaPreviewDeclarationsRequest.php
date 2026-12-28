<?php

namespace Nordlet\Declarations\Requests;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class HuKivaPreviewDeclarationsRequest extends JsonSerializableType
{
    /**
     * @var string $period Quarterly advance period (e.g. `2026-Q4`) or annual tax year (`2026`)
     */
    #[JsonProperty('period')]
    public string $period;

    /**
     * @param array{
     *   period: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->period = $values['period'];
    }
}
