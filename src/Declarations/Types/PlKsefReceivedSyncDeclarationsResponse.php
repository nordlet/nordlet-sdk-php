<?php

namespace Nordlet\Declarations\Types;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;

class PlKsefReceivedSyncDeclarationsResponse extends JsonSerializableType
{
    /**
     * @var value-of<PlKsefReceivedSyncDeclarationsResponseState> $state
     */
    #[JsonProperty('state')]
    public string $state;

    /**
     * @var ?string $from
     */
    #[JsonProperty('from')]
    public ?string $from;

    /**
     * @var int $stored
     */
    #[JsonProperty('stored')]
    public int $stored;

    /**
     * @var int $linked
     */
    #[JsonProperty('linked')]
    public int $linked;

    /**
     * @var int $skipped
     */
    #[JsonProperty('skipped')]
    public int $skipped;

    /**
     * @param array{
     *   state: value-of<PlKsefReceivedSyncDeclarationsResponseState>,
     *   stored: int,
     *   linked: int,
     *   skipped: int,
     *   from?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->state = $values['state'];
        $this->from = $values['from'] ?? null;
        $this->stored = $values['stored'];
        $this->linked = $values['linked'];
        $this->skipped = $values['skipped'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
