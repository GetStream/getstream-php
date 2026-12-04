<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class ReceivedResolution extends BaseModel
{
    public function __construct(
        public ?array $viewerSecondsByTier = null,
        public ?array $viewersByMaxTier = null,
        public ?array $viewerBytesByTier = null,
        public ?array $publisherSecondsByTier = null,
        public ?ReceivedResolutionCoverage $coverage = null,
        public ?string $note = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
