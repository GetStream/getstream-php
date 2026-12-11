<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Emitted once per retention cleanup batch with the channels it hard-deleted.
 */
class RetentionChannelsDeletedEvent extends BaseModel
{
    public function __construct(
        public ?string $type = null, // The type of event: "retention.channels.deleted" in this case
        public ?\DateTime $createdAt = null, // Date/time of creation
        public ?\DateTime $receivedAt = null,
        public ?object $custom = null,
        public ?string $policy = null, // The retention policy run that deleted the channels, e.g. inactive-channels or inactive-channels@type:messaging
        public ?string $channelType = null, // The channel type the run was limited to, set only for per-channel-type runs
        /** @var array<RetentionDeletedChannel>|null */
        #[ArrayOf(RetentionDeletedChannel::class)]
        public ?array $channels = null, // The channels the batch deleted
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
