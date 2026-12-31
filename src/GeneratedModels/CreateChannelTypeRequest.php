<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class CreateChannelTypeRequest extends BaseModel
{
    public function __construct(
        public ?string $name = null, // Channel type name
        public ?bool $typingEvents = null, // Typing events
        public ?bool $readEvents = null, // Read events
        public ?bool $connectEvents = null, // Connect events
        public ?bool $deliveryEvents = null,
        public ?bool $reactions = null, // Reactions
        public ?bool $replies = null, // Replies
        public ?bool $quotes = null, // Enables message quotes
        public ?bool $search = null, // Search
        public ?bool $mutes = null, // Mutes
        public ?bool $uploads = null, // Uploads
        public ?bool $urlEnrichment = null, // URL enrichment
        public ?bool $customEvents = null, // Custom events
        public ?bool $pushNotifications = null, // Push notifications
        public ?bool $reminders = null, // Enables message reminders
        public ?bool $markMessagesPending = null, // Mark messages pending
        public ?bool $polls = null, // Polls
        public ?bool $userMessageReminders = null,
        public ?bool $sharedLocations = null, // Enables shared location messages
        public ?bool $countMessages = null, // Count messages in channel.
        public ?array $markTypes = null, // Message mark types members can send in channels of this type, for example played
        public ?string $messageRetention = null, // Message retention. One of: infinite, numeric
        public ?int $maxMessageLength = null, // Max message length
        public ?string $automod = null, // Automod. One of: disabled, simple, AI
        public ?string $automodBehavior = null, // Automod behavior. One of: flag, block
        public ?array $commands = null, // List of commands that channel supports
        /** @var array<PolicyRequest>|null */
        #[ArrayOf(PolicyRequest::class)]
        public ?array $permissions = null, // List of permissions for the channel type
        public ?array $grants = null, // List of grants for the channel type
        public ?string $blocklist = null, // Blocklist
        public ?string $blocklistBehavior = null, // Blocklist behavior. One of: flag, block, shadow_block
        /** @var array<BlockListOptions>|null */
        #[ArrayOf(BlockListOptions::class)]
        public ?array $blocklists = null, // Blocklists
        public ?Thresholds $automodThresholds = null, // Sets thresholds for AI moderation
        public ?int $partitionSize = null, // Partition size
        public ?string $partitionTtl = null, // Partition TTL
        public ?bool $skipLastMsgUpdateForSystemMsgs = null,
        public ?string $pushLevel = null, // Default push notification level for the channel type. One of: all, all_mentions, mentions, direct_mentions, none
        public ?ChatPreferences $chatPreferences = null,
        public ?bool $voiceTranscription = null, // Transcribe voice recording attachments.
        public ?AutoTranslationConfig $autoTranslation = null, // Auto translation settings. Unset fields take the default on a channel type and keep the channel type's value in config overrides.
        public ?int $messageEditWindow = null, // Seconds after creation during which the author can edit their own message, 0 means no limit
        public ?int $messageDeleteWindow = null, // Seconds after creation during which the author can delete their own message, 0 means no limit
        public ?bool $promoteOnLastModeratorLeave = null, // When the last channel moderator leaves or is removed, makes the longest-standing member a channel moderator
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
