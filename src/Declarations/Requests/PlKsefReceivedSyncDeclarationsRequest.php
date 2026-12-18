<?php

namespace Nordlet\Declarations\Requests;

use Nordlet\Core\Json\JsonSerializableType;
use DateTime;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Core\Types\Date;

class PlKsefReceivedSyncDeclarationsRequest extends JsonSerializableType
{
    /**
     * @var ?DateTime $from
     */
    #[JsonProperty('from'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $from;

    /**
     * @param array{
     *   from?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->from = $values['from'] ?? null;
    }
}
