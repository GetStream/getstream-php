<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class ReceivedResolutionCoverage extends BaseModel
{
    public function __construct(
        public ?bool $usageReportsFound = null,
        public ?int $sfus = null,
        public ?int $userSessions = null,
        public ?string $absentReason = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
