<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class ModerationReviewContextResponse extends BaseModel
{
    public function __construct(
        public ?int $version = null,
        public ?string $kind = null,
        public ?bool $available = null,
        public ?string $reason = null,
        public ?\DateTime $cutoffAt = null,
        public ?\DateTime $capturedAt = null,
        public ?bool $truncated = null,
        /** @var array<ModerationContextCaptionResponse>|null */
        #[ArrayOf(ModerationContextCaptionResponse::class)]
        public ?array $captions = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
