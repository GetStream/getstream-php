<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class ExportMessagesRequest extends BaseModel
{
    public function __construct(
        public ?\DateTime $since = null, // Start of the export window (inclusive)
        public ?\DateTime $until = null, // End of the export window (exclusive)
        public ?array $includeFields = null, // Subset of message columns to include (defaults to a standard set)
        public ?bool $clearDeletedMessageText = null, // Set if deleted message text should be cleared
        public ?bool $includeTruncatedMessages = null, // Set if you want to include messages hidden by channel truncation
        public ?bool $includeSoftDeletedChannels = null, // Set if you want to include messages of deleted channels
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
