<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class SetRetentionPolicyRequest extends BaseModel
{
    public function __construct(
        public ?string $policy = null, // What a retention policy applies to.
        public ?int $maxAgeHours = null,
        public ?string $channelType = null,
        public ?bool $skipNotification = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
