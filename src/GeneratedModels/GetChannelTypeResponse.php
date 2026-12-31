<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Basic response information
 */
class GetChannelTypeResponse extends BaseModel
{
    public function __construct(
        /** @var array<PolicyRequest>|null */
        #[ArrayOf(PolicyRequest::class)]
        public ?array $permissions = null,
        public ?array $grants = null,
        public ?\DateTime $createdAt = null,
        public ?\DateTime $updatedAt = null,
        public ?string $name = null,
        public ?bool $typingEvents = null,
        public ?bool $readEvents = null,
        public ?bool $connectEvents = null,
        public ?bool $deliveryEvents = null,
        public ?bool $search = null,
        public ?bool $reactions = null,
        public ?bool $replies = null,
        public ?bool $quotes = null,
        public ?bool $mutes = null,
        public ?bool $uploads = null,
        public ?bool $urlEnrichment = null,
        public ?bool $customEvents = null,
        public ?bool $pushNotifications = null,
        public ?bool $reminders = null,
        public ?bool $markMessagesPending = null,
        public ?bool $polls = null,
        public ?bool $userMessageReminders = null,
        public ?bool $sharedLocations = null,
        public ?bool $countMessages = null,
        public ?array $markTypes = null,
        public ?string $messageRetention = null,
        public ?int $maxMessageLength = null,
        public ?string $automod = null, // Automod level applied to a channel type.
        public ?string $automodBehavior = null, // What automod or a blocklist does when it matches.
        public ?string $blocklist = null,
        public ?string $blocklistBehavior = null, // What automod or a blocklist does when it matches.
        /** @var array<BlockListOptions>|null */
        #[ArrayOf(BlockListOptions::class)]
        public ?array $blocklists = null,
        public ?array $allowedFlagReasons = null,
        public ?Thresholds $automodThresholds = null, // Sets thresholds for AI moderation
        public ?int $partitionSize = null,
        public ?string $partitionTtl = null,
        public ?bool $skipLastMsgUpdateForSystemMsgs = null,
        public ?string $pushLevel = null, // Sets the push notification level for a channel type
        public ?ChatPreferences $chatPreferences = null,
        public ?bool $voiceTranscription = null,
        public ?AutoTranslationConfig $autoTranslation = null, // Auto translation settings. Unset fields take the default on a channel type and keep the channel type's value in config overrides.
        public ?int $messageEditWindow = null,
        public ?int $messageDeleteWindow = null,
        public ?bool $promoteOnLastModeratorLeave = null,
        /** @var array<Command>|null */
        #[ArrayOf(Command::class)]
        public ?array $commands = null,
        public ?string $duration = null, // Duration of the request in milliseconds
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
