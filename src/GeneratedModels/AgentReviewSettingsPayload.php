<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Settings for the moderation agent reviewer, which reviews moderation outcomes and proposes or applies an action.
 */
class AgentReviewSettingsPayload extends BaseModel
{
    public function __construct(
        public ?bool $enabled = null, // Read-only. Derived from organization access, configuration and enabled tasks. Set individual tasks to pause or resume them.
        /** @deprecated */
        public ?string $mode = null, // Deprecated: Update App rejects mode with HTTP 400. Configure individual tasks instead.
        /** @deprecated */
        public ?string $scope = null, // Deprecated: Update App rejects scope with HTTP 400. Use tasks, policies and rule_ids instead.
        /** @deprecated */
        public ?float $sampleRate = null, // Deprecated: Update App rejects sample_rate with HTTP 400. Omit it. Stream manages sampling.
        public ?string $agentConfigID = null, // Deprecated identifier kept for compatibility; it does not configure or enable Nora.
        public ?int $contextDays = null, // Days of the user's moderation history given to the agent. Defaults to 7, at most 30.
        public ?int $contextMessages = null, // Surrounding items given to the agent on each side of the reviewed one: chat messages, Feeds comments, or the author's other Feeds activities. Defaults to 20, at most 100.
        /** @deprecated */
        public ?float $autoActMinConfidence = null, // Deprecated: Update App rejects auto_act_min_confidence with HTTP 400. Use min_confidence only on a review_queue task with when_sure set to close.
        public ?int $maxConcurrency = null, // Read-only Stream limit on concurrent reviews. Defaults to 10, at most 100.
        public ?bool $reviewImages = null, // Sends the images of the content under review to the agent, so it can judge them alongside the text. The agent config must run on a model that sees images. Defaults to false.
        public ?array $ruleIds = null, // Moderation rule IDs of the app, of any rule type, whose flagged review queue items and call rule fires are reviewed, at most 100. Empty means every rule. Label results are not filtered by rule.
        /** @var array<AgentReviewTaskPayload>|null */
        #[ArrayOf(AgentReviewTaskPayload::class)]
        public ?array $tasks = null, // What the agent reviewer does, at most one task per type. With no enabled review_queue task, review queue review is off.
        public ?array $policies = null, // Policy keys whose review queue items, call rule fires and label results are reviewed, at most 50. Empty means every policy.
        public ?int $dailyLimit = null, // The most reviews per app per UTC day, all tasks together, at most 10000000. Review queue items and call rule fires are reviewed first; label results get an hourly share of what is left. Defaults to 100000.
        public ?NoraGuidancePayload $config = null,
        public ?bool $insightsAvailable = null, // Read only, on effective_agent_review: whether insights are available to the app, so the insights task can be turned on.
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
