<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class UnstableTail extends BaseModel
{
    public function __construct(
        public ?int $stableViewers = null,
        public ?float $stablePct = null,
        public ?int $unstableTotal = null,
        public ?UnstableByCause $unstableByCause = null,
        public ?UnstableSupporting $supporting = null,
        public ?string $note = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
