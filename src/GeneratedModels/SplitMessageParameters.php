<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * split_message params: how a user's recent short messages in a channel are joined, and the blocklists and LLM labels the joined text is matched against
 */
class SplitMessageParameters extends BaseModel
{
    public function __construct(
        public ?array $blocklistMatch = null,
        public ?array $llmHarmLabels = null,
        public ?int $maxFragmentLength = null,
        public ?int $minMessages = null,
        public ?string $timeWindow = null,
        public ?bool $actionAllMessages = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
