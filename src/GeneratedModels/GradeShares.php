<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class GradeShares extends BaseModel
{
    public function __construct(
        public ?float $a = null,
        public ?float $b = null,
        public ?float $c = null,
        public ?float $d = null,
        public ?float $e = null,
        public ?float $f = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
