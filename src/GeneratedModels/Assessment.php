<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class Assessment extends BaseModel
{
    public function __construct(
        public ?string $urgencyBasis = null,
        public ?string $outcome = null,
        public ?string $claim = null,
        public ?array $evidenceIds = null,
        public ?array $counterevidenceIds = null,
        public ?string $uncertainty = null,
        public ?string $nextStep = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
