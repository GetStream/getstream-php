<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Emitted when a reaction write violates the app message schema while the schema is in report mode.
 */
class ReactionSchemaViolationEvent extends BaseModel
{
    public function __construct(
        public ?string $type = null, // The type of event: "reaction.schema_violation" in this case
        public ?\DateTime $createdAt = null, // Date/time of creation
        public ?\DateTime $receivedAt = null,
        public ?object $custom = null,
        public ?string $cid = null, // The CID of the channel the reaction was written to
        public ?UserResponseCommonFields $user = null,
        public ?string $messageID = null, // The ID of the message the reaction belongs to
        public ?string $operation = null, // The write that was checked, always reaction
        /** @var array<SchemaViolation>|null */
        #[ArrayOf(SchemaViolation::class)]
        public ?array $violations = null, // The schema violations found
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
