<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class NoraEvidenceItem extends BaseModel
{
    public function __construct(
        public ?string $contentSha256 = null,
        public ?string $nativeMessageID = null,
        public ?string $recordID = null,
        public ?string $authorID = null,
        public ?string $channelID = null,
        public ?string $entityType = null,
        public ?\DateTime $accountCreatedAt = null,
        public ?string $timeBasis = null,
        public ?string $role = null,
        public ?string $reviewQueueItemID = null,
        public ?string $labelResultID = null,
        public ?string $text = null,
        public ?string $verdict = null,
        public ?string $reason = null,
        public ?\DateTime $createdAt = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
