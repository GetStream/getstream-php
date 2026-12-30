<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class GetAgentReviewStatusResponse extends BaseModel
{
    public function __construct(
        public ?string $lastError = null, // Why the latest review failed. Absent unless that review failed
        public ?int $reviewed = null, // Reviews that finished in the last 7 days
        public ?int $applied = null, // Actions Nora took in the last 7 days
        public ?int $escalated = null, // Items Nora escalated in the last 7 days
        public ?string $duration = null,
        /** @var array<AgentReviewTaskStatusResponse>|null */
        #[ArrayOf(AgentReviewTaskStatusResponse::class)]
        public ?array $tasks = null, // Reviewed per agent_review task, one entry per task type. Absent while the agent reviewer is off
        public ?int $falsePositive = null, // Queue and call-fire reviews in the last 7 days that Nora called a false positive
        public ?int $violation = null, // Queue and call-fire reviews in the last 7 days that Nora confirmed
        public ?int $uncertain = null, // Queue and call-fire reviews in the last 7 days that Nora was not sure about
        public ?int $missedHarm = null, // Label reviews in the last 7 days that Nora called missed harm
        public ?int $clean = null, // Label reviews in the last 7 days that Nora would have let through
        public ?AgentReviewAgreementResponse $reviewAgreement = null,
        public ?int $possibleFalseNegatives = null, // Distinct queue items Nora flagged from unflagged messages in the last 7 UTC days
        public ?int $skipped = null, // Reviews skipped without a verdict in the last 7 UTC days
        public ?int $failed = null, // Reviews that failed permanently in the last 7 UTC days
        /** @var array<AgentReviewDayResponse>|null */
        #[ArrayOf(AgentReviewDayResponse::class)]
        public ?array $daily = null, // Up to 90 UTC days of published task and agreement counts
        public ?bool $statsPending = null, // The current seven-day window is still being populated
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
