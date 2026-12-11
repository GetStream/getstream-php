<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * A channel hard-deleted by the retention cleanup
 */
class RetentionDeletedChannel extends BaseModel
{
    public function __construct(
        public ?string $cid = null, // The CID of the deleted channel
        public ?string $type = null, // The type of the deleted channel
        public ?string $id = null, // The ID of the deleted channel
        public ?int $memberCount = null, // The number of members the channel had
        public ?array $memberIds = null, // IDs of the channel's members, at most 100; member_count gives the full count
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
