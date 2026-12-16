<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * One Nora insight card
 */
class NoraInsightCardResponse extends BaseModel
{
    public function __construct(
        public ?NoraInsightResponse $insight = null, // One Nora insight card
        public ?string $duration = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
