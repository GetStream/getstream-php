<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class AgentReviewDayResponse extends BaseModel
{
    public function __construct(
        public ?string $date = null, // UTC review date in YYYY-MM-DD format
        public ?\DateTime $updatedAt = null, // Last successful daily refresh
        /** @var array<AgentReviewTaskStatusResponse>|null */
        #[ArrayOf(AgentReviewTaskStatusResponse::class)]
        public ?array $tasks = null, // Completed reviews by task on this date
        public ?int $possibleFalseNegatives = null, // Queue items found by sampling
        public ?int $skipped = null, // Reviews skipped
        public ?int $failed = null, // Reviews that failed permanently
        public ?int $applied = null, // Actions Nora applied
        public ?int $escalated = null, // Items Nora escalated
        public ?AgentReviewAgreementResponse $reviewAgreement = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
