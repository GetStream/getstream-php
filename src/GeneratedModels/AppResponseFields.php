<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * A type representing the app settings.
 */
class AppResponseFields extends BaseModel
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null, // The name of the app.
        public ?string $organization = null,
        public ?string $placement = null,
        public ?PushNotificationFields $pushNotifications = null,
        public ?string $webhookUrl = null,
        public ?string $moderationWebhookUrl = null,
        /** @var array<string, ChannelConfig>|null */
        #[MapOf(ChannelConfig::class)]
        public ?array $channelConfigs = null,
        /** @var array<string, CallType>|null */
        #[MapOf(CallType::class)]
        public ?array $callTypes = null,
        public ?array $policies = null,
        public ?bool $suspended = null,
        public ?string $suspendedExplanation = null,
        public ?bool $disableAuthChecks = null,
        public ?bool $disablePermissionsChecks = null,
        public ?string $permissionVersion = null,
        public ?array $userSearchDisallowedRoles = null,
        public ?bool $multiTenantEnabled = null,
        public ?bool $allowMultiUserDevices = null,
        public ?bool $imageModerationEnabled = null,
        public ?bool $asyncUrlEnrichEnabled = null, // A boolean value determining if async url enrichment is enabled.
        public ?array $imageModerationLabels = null,
        public ?array $allowedFlagReasons = null,
        public ?bool $autoTranslationEnabled = null, // A boolean value determining if auto translation is enabled.
        public ?string $beforeMessageSendHookUrl = null,
        public ?int $beforeMessageSendHookAttemptTimeoutMs = null,
        public ?string $customActionHandlerUrl = null,
        public ?string $enforceUniqueUsernames = null,
        public ?string $videoPrimaryUseCase = null,
        public ?string $chatPrimaryUseCase = null,
        public ?string $sqsUrl = null,
        public ?string $sqsKey = null,
        public ?string $sqsSecret = null,
        public ?string $snsTopicArn = null,
        public ?string $snsKey = null,
        public ?string $snsSecret = null,
        public ?FileUploadConfig $fileUploadConfig = null,
        public ?FileUploadConfig $imageUploadConfig = null,
        public ?AppDefaults $defaults = null, // Request limit defaults applied by the server when the corresponding field is omitted.
        public ?\DateTime $revokeTokensIssuedBefore = null,
        public ?array $grants = null,
        public ?bool $campaignEnabled = null,
        public ?array $webhookEvents = null,
        public ?int $remindersInterval = null,
        public ?int $cdnExpirationSeconds = null,
        /** @var array<GeofenceResponse>|null */
        #[ArrayOf(GeofenceResponse::class)]
        public ?array $geofences = null,
        public ?DataDogInfo $datadogInfo = null,
        public ?bool $moderationEnabled = null,
        public ?bool $moderationMultitenantBlocklistEnabled = null,
        public ?bool $guestUserCreationDisabled = null,
        public ?ModerationDashboardPreferences $moderationDashboardPreferences = null,
        /** @var array<EventHook>|null */
        #[ArrayOf(EventHook::class)]
        public ?array $eventHooks = null,
        public ?bool $useHookV2 = null,
        public ?bool $userResponseTimeEnabled = null,
        public ?bool $moderationLlmConfigurabilityEnabled = null,
        public ?int $maxAggregatedActivitiesLength = null,
        public ?bool $feedAuditLogsEnabled = null,
        public ?bool $moderationOnboardingComplete = null,
        public ?bool $moderationVideoCallModerationEnabled = null,
        public ?bool $moderationAudioCallModerationEnabled = null,
        /** @deprecated */
        public ?bool $moderationKeyframeVideoEnabled = null, // The app's stored keyframe video moderation setting. Deprecated: no longer affects video moderation; keyframe runs wherever the shard has a keyframe worker, AWS Rekognition elsewhere
        public ?string $moderationS3ImageAccessRoleArn = null,
        public ?array $activityMetricsConfig = null,
        public ?bool $memberCustomOnMessagesEnabled = null,
        public ?bool $memberCustomOnMentionedUsersEnabled = null,
        public ?bool $memberCustomOnTypingEventsEnabled = null,
        public ?bool $twoWayBlockEffectEnabled = null,
        public ?bool $beforeMessageSendHookSystemMessages = null,
        public ?bool $enableHookPayloadCompression = null, // Whether outbound webhook payloads (HTTP, SQS, SNS and Pub/Sub) are gzip-compressed.
        public ?AgentReviewSettingsPayload $agentReview = null, // Settings for the moderation agent reviewer, which reviews moderation outcomes and proposes or applies an action.
        public ?AgentReviewSettingsPayload $effectiveAgentReview = null, // Settings for the moderation agent reviewer, which reviews moderation outcomes and proposes or applies an action.
        public ?MessageMarksConfig $messageMarks = null, // The app's message marks policy: the mark types it defines or overrides, and the privacy switch. The channel type's mark_types says which of them are on in its channels.
        public ?MessageSchemaSettings $messageSchema = null, // The app's message schema settings: how strictly messages and reactions are checked, and the JSON Schemas they are checked against.
        public ?bool $videoDailyDigestEnabled = null, // Whether the daily livestream digest is on for the app.
        public ?array $videoDailyDigestCallTypes = null, // The call types the daily livestream digest covers. Omitted when the app has no list.
        public ?bool $aiModerationEnabled = null, // Whether AI moderation is enabled for the app's organization.
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
