<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class SearchResultMessage extends BaseModel
{
    public function __construct(
        public ?string $id = null,
        public ?string $text = null,
        public ?string $mml = null,
        public ?string $command = null,
        public ?string $html = null,
        public ?string $type = null,
        public ?UserResponse $user = null, // User response object
        public ?ChannelMemberPartialResponse $member = null,
        /** @var array<Attachment>|null */
        #[ArrayOf(Attachment::class)]
        public ?array $attachments = null,
        /** @var array<ReactionResponse>|null */
        #[ArrayOf(ReactionResponse::class)]
        public ?array $latestReactions = null,
        /** @var array<ReactionResponse>|null */
        #[ArrayOf(ReactionResponse::class)]
        public ?array $ownReactions = null,
        public ?array $reactionCounts = null,
        public ?array $reactionScores = null,
        /** @var array<string, ReactionGroupResponse>|null */
        #[MapOf(ReactionGroupResponse::class)]
        public ?array $reactionGroups = null,
        public ?string $parentID = null,
        public ?bool $showInChannel = null,
        public ?int $replyCount = null,
        public ?int $deletedReplyCount = null,
        public ?string $quotedMessageID = null,
        public ?MessageResponse $quotedMessage = null, // Represents any chat message
        /** @var array<UserResponse>|null */
        #[ArrayOf(UserResponse::class)]
        public ?array $threadParticipants = null,
        public ?string $cid = null,
        public ?\DateTime $createdAt = null,
        public ?\DateTime $updatedAt = null,
        public ?\DateTime $deletedAt = null,
        public ?object $custom = null,
        public ?bool $shadowed = null,
        public ?array $imageLabels = null,
        /** @var array<UserResponse>|null */
        #[ArrayOf(UserResponse::class)]
        public ?array $mentionedUsers = null,
        public ?array $mentionedRoles = null,
        public ?array $mentionedGroupIds = null,
        /** @var array<UserGroupResponse>|null */
        #[ArrayOf(UserGroupResponse::class)]
        public ?array $mentionedGroups = null,
        public ?bool $mentionedChannel = null,
        public ?bool $mentionedHere = null,
        public ?array $i18n = null,
        public ?bool $silent = null,
        public ?bool $pinned = null,
        public ?\DateTime $pinnedAt = null,
        public ?UserResponse $pinnedBy = null, // User response object
        public ?\DateTime $pinExpires = null,
        public ?\DateTime $messageTextUpdatedAt = null,
        public ?string $pollID = null,
        public ?PollResponseData $poll = null,
        public ?array $collectionRefs = null,
        /** @var array<string, EnrichedCollectionResponse>|null */
        #[MapOf(EnrichedCollectionResponse::class)]
        public ?array $collections = null,
        public ?ModerationV2Response $moderation = null,
        public ?array $restrictedVisibility = null,
        public ?DraftResponse $draft = null,
        public ?ReminderResponseData $reminder = null,
        public ?SharedLocationResponseData $sharedLocation = null,
        /** @var array<string, MarkGroupResponse>|null */
        #[MapOf(MarkGroupResponse::class)]
        public ?array $markGroups = null,
        /** @var array<OwnMarkResponse>|null */
        #[ArrayOf(OwnMarkResponse::class)]
        public ?array $ownMarks = null,
        public ?bool $deletedForMe = null,
        /** @var array<string, ChannelMemberPartialResponse>|null */
        #[MapOf(ChannelMemberPartialResponse::class)]
        public ?array $mentionedChannelMembers = null,
        public ?ChannelResponse $channel = null, // Represents channel in chat
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
