<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Emitted when a message write violates the app message schema while the schema is in report mode.
 */
class MessageSchemaViolationEvent extends BaseModel
{
    public function __construct(
        public ?string $type = null, // The type of event: "message.schema_violation" in this case
        public ?\DateTime $createdAt = null, // Date/time of creation
        public ?\DateTime $receivedAt = null,
        public ?object $custom = null,
        public ?string $cid = null, // The CID of the channel the message was written to
        public ?UserResponseCommonFields $user = null,
        public ?string $messageID = null, // The ID of the message that violated the schema. The event is sent when the write is checked, so the message may never be stored: the write can fail later, and a channel update whose change is a no-op sends no system message
        public ?string $scheduledMessageID = null, // The ID of the scheduled message, set for scheduled message writes
        public ?string $operation = null, // The write that was checked: send, update, partial_update, schedule, update_scheduled, live_location or system_message
        /** @var array<SchemaViolation>|null */
        #[ArrayOf(SchemaViolation::class)]
        public ?array $violations = null, // The schema violations found
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
