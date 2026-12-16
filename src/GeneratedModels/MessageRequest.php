<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Message data for creating or updating a message
 */
class MessageRequest extends BaseModel
{
    public function __construct(
        public ?string $id = null, // Message ID is unique string identifier of the message
        public ?string $text = null, // Text of the message. Should be empty if `mml` is provided
        public ?string $mml = null, // Should be empty if `text` is provided. Can only be set when using server-side API
        /** @var array<Attachment>|null */
        #[ArrayOf(Attachment::class)]
        public ?array $attachments = null, // Array of message attachments
        public ?string $parentID = null, // ID of parent message (thread)
        public ?bool $showInChannel = null, // Whether thread reply should be shown in the channel as well
        public ?object $custom = null,
        public ?array $mentionedUsers = null, // Array of user IDs to mention
        public ?array $mentionedRoles = null,
        public ?array $mentionedGroupIds = null, // List of user group IDs to mention. Group members who are also channel members will receive push notifications. Max 10 groups
        public ?array $collectionRefs = null, // Feeds collections this message references, as name:id. Each is returned with its current data in the message's collections when the message is read. Max 10
        public ?bool $mentionedChannel = null,
        public ?bool $mentionedHere = null,
        public ?string $quotedMessageID = null,
        public ?string $html = null, // Contains HTML markup of the message. Can only be set when using server-side API
        public ?string $type = null, // Contains type of the message. One of: regular, system
        public ?bool $silent = null, // Whether message is silent or not
        public ?bool $pinned = null, // Whether message is pinned or not
        public ?\DateTime $pinnedAt = null, // Date when message got pinned
        public ?\DateTime $pinExpires = null, // Date when pinned message expires
        public ?array $restrictedVisibility = null, // A list of user ids that have restricted visibility to the message
        public ?string $userID = null,
        public ?UserRequest $user = null, // User request object
        public ?string $pollID = null, // Identifier of the poll to include in the message
        public ?SharedLocation $sharedLocation = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
