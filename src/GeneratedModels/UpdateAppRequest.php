<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class UpdateAppRequest extends BaseModel
{
    public function __construct(
        public ?bool $disableAuthChecks = null,
        public ?bool $disablePermissionsChecks = null,
        public ?APNConfig $apnConfig = null,
        public ?FirebaseConfig $firebaseConfig = null,
        public ?HuaweiConfig $huaweiConfig = null,
        public ?XiaomiConfig $xiaomiConfig = null,
        public ?PushConfig $pushConfig = null,
        public ?string $webhookUrl = null,
        public ?bool $moderationEnabled = null,
        public ?bool $moderationAnalyticsEnabled = null,
        public ?bool $moderationOnboardingComplete = null,
        public ?string $moderationWebhookUrl = null,
        public ?string $permissionVersion = null,
        public ?array $userSearchDisallowedRoles = null,
        public ?bool $multiTenantEnabled = null,
        public ?array $imageModerationLabels = null,
        public ?array $imageModerationBlockLabels = null,
        public ?bool $imageModerationEnabled = null,
        public ?array $allowedFlagReasons = null,
        public ?bool $autoTranslationEnabled = null,
        public ?bool $asyncUrlEnrichEnabled = null,
        public ?string $beforeMessageSendHookUrl = null,
        public ?int $beforeMessageSendHookAttemptTimeoutMs = null,
        public ?string $customActionHandlerUrl = null,
        public ?string $enforceUniqueUsernames = null,
        public ?string $sqsUrl = null,
        public ?string $sqsKey = null,
        public ?string $sqsSecret = null,
        public ?string $snsTopicArn = null,
        public ?string $snsKey = null,
        public ?string $snsSecret = null,
        public ?FileUploadConfig $imageUploadConfig = null,
        public ?FileUploadConfig $fileUploadConfig = null,
        public ?\DateTime $revokeTokensIssuedBefore = null, // Revokes tokens issued before this date
        public ?array $webhookEvents = null,
        public ?bool $channelHideMembersOnly = null,
        public ?array $grants = null,
        public ?bool $migratePermissionsToV2 = null,
        public ?int $remindersInterval = null,
        public ?int $remindersMaxMembers = null,
        public ?int $remindersMaxPerUser = null,
        public ?int $cdnExpirationSeconds = null,
        public ?AsyncModerationConfiguration $asyncModerationConfig = null,
        public ?DataDogInfo $datadogInfo = null,
        public ?string $feedsV2Region = null,
        public ?bool $feedsModerationEnabled = null,
        public ?bool $feedAuditLogsEnabled = null,
        public ?bool $guestUserCreationDisabled = null,
        public ?ModerationDashboardPreferences $moderationDashboardPreferences = null,
        /** @var array<EventHook>|null */
        #[ArrayOf(EventHook::class)]
        public ?array $eventHooks = null,
        public ?bool $enableHookPayloadCompression = null,
        public ?bool $userResponseTimeEnabled = null,
        public ?int $maxAggregatedActivitiesLength = null,
        public ?bool $memberCustomOnMessagesEnabled = null,
        public ?string $moderationS3ImageAccessRoleArn = null,
        public ?array $activityMetricsConfig = null,
        public ?string $videoPrimaryUseCase = null,
        public ?string $chatPrimaryUseCase = null,
        public ?bool $memberCustomOnMentionedUsersEnabled = null,
        public ?bool $memberCustomOnTypingEventsEnabled = null,
        public ?bool $twoWayBlockEffectEnabled = null,
        public ?bool $videoDailyDigestEnabled = null, // Turns the daily livestream digest on or off. Turning it on needs video_daily_digest_call_types
        public ?array $videoDailyDigestCallTypes = null, // The call types the daily livestream digest covers: names of the app's call types, without duplicates. Replaces the stored list as a whole. Cannot be empty while the digest is on
        public ?AgentReviewSettingsPayload $agentReview = null, // Settings for the moderation agent reviewer, which reviews moderation outcomes and proposes or applies an action.
        public ?MessageMarksConfig $messageMarks = null, // The app's message marks policy: the mark types it defines or overrides, and the privacy switch. The channel type's mark_types says which of them are on in its channels.
        public ?MessageSchemaSettings $messageSchema = null, // The app's message schema settings: how strictly messages and reactions are checked, and the JSON Schemas they are checked against.
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
