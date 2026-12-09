<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class DeleteActivitiesRequest extends BaseModel
{
    public function __construct(
        public ?array $ids = null, // List of activity IDs to delete
        public ?bool $hardDelete = null, // Whether to permanently delete the activities
        public ?bool $deleteNotificationActivity = null, // Whether to also delete any notification activities created from mentions in these activities
        public ?string $userID = null, // Server-side only. The user the delete is made for (user.id works too; if both are set they must match). A soft delete records this user as the deleter, so they can restore the activities client-side; without it, no client can restore a server-side delete.
        public ?UserRequest $user = null, // User request object
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
