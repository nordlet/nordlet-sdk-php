<?php

namespace Nordlet\Account\Requests;

use Nordlet\Core\Json\JsonSerializableType;
use Nordlet\Core\Json\JsonProperty;
use Nordlet\Account\Types\FeedbackSubmitAccountRequestCategory;
use Nordlet\Account\Types\FeedbackSubmitAccountRequestSource;

class FeedbackSubmitAccountRequest extends JsonSerializableType
{
    /**
     * @var string $message
     */
    #[JsonProperty('message')]
    public string $message;

    /**
     * @var ?value-of<FeedbackSubmitAccountRequestCategory> $category
     */
    #[JsonProperty('category')]
    public ?string $category;

    /**
     * @var ?value-of<FeedbackSubmitAccountRequestSource> $source
     */
    #[JsonProperty('source')]
    public ?string $source;

    /**
     * @var ?string $operation
     */
    #[JsonProperty('operation')]
    public ?string $operation;

    /**
     * @param array{
     *   message: string,
     *   category?: ?value-of<FeedbackSubmitAccountRequestCategory>,
     *   source?: ?value-of<FeedbackSubmitAccountRequestSource>,
     *   operation?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->message = $values['message'];
        $this->category = $values['category'] ?? null;
        $this->source = $values['source'] ?? null;
        $this->operation = $values['operation'] ?? null;
    }
}
