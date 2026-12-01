<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class ConcurrencyBuckets extends BaseModel
{
    public function __construct(
        public ?string $start = null,
        public ?int $bucketMinutes = null,
        public ?array $max = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
