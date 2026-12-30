<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class UpdateMessagePartialRequest extends BaseModel
{
    public function __construct(
        public ?bool $skipEnrichUrl = null, // Skip enriching the URL in the message
        public ?bool $skipPush = null,
        public ?object $set = null, // Sets new field values
        public ?array $unset = null, // Array of field names to unset
        public ?string $userID = null,
        public ?UserRequest $user = null, // User request object
        public ?bool $forceModeration = null, // If true, forces moderation to run for server-side requests. By default, server-side requests skip moderation. Client-side requests always run moderation regardless of this field.
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
