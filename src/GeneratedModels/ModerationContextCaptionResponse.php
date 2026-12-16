<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class ModerationContextCaptionResponse extends BaseModel
{
    public function __construct(
        public ?string $contentID = null,
        public ?string $entityCreatorID = null,
        public ?string $text = null,
        public ?\DateTime $publishedAt = null,
        public ?\DateTime $receivedAt = null,
        public ?string $timestampSource = null,
        public ?bool $truncated = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
