<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class NoraLink extends BaseModel
{
    public function __construct(
        public ?string $kind = null,
        public ?object $params = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
