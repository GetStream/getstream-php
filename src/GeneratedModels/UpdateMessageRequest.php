<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class UpdateMessageRequest extends BaseModel
{
    public function __construct(
        public ?MessageRequest $message = null, // Message data for creating or updating a message
        public ?bool $skipPush = null,
        public ?bool $skipEnrichUrl = null, // Skip enrich URL
        public ?bool $forceModeration = null, // If true, forces moderation to run for server-side requests. By default, server-side requests skip moderation. Client-side requests always run moderation regardless of this field.
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
