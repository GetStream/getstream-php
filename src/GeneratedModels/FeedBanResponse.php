<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class FeedBanResponse extends BaseModel
{
    public function __construct(
        public ?string $targetUserID = null, // ID of the banned user
        public ?string $feedFid = null, // Feed where the ban applies, in group:id format
        public ?string $createdByID = null, // ID of the moderator who issued the ban, when available
        public ?string $reason = null, // Explanation for the ban
        public ?\DateTime $createdAt = null, // Time the ban was first created
        public ?\DateTime $expires = null, // Ban expiry time. Absent for permanent bans.
        public ?UserResponse $user = null, // User response object
        public ?UserResponse $createdBy = null, // User response object
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
