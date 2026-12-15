<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class NoraSkipDetailsResponse extends BaseModel
{
    public function __construct(
        public ?\DateTime $skippedAt = null,
        public ?\DateTime $flagCreatedAt = null,
        public ?int $ageSeconds = null,
        public ?int $maxAgeSeconds = null,
        public ?int $dailyLimit = null,
        public ?int $queueCapacity = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
