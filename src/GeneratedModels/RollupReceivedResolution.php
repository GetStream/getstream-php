<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class RollupReceivedResolution extends BaseModel
{
    public function __construct(
        public ?array $viewerSecondsByTier = null,
        public ?int $broadcastsWithUsage = null,
        public ?int $broadcastsTotal = null,
        public ?string $note = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
