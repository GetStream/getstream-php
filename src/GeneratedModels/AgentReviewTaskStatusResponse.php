<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class AgentReviewTaskStatusResponse extends BaseModel
{
    public function __construct(
        public ?string $type = null, // The agent_review task
        public ?int $reviewed = null, // Reviews of this task that finished in the reporting period
        public ?int $falsePositive = null, // Wrong first-layer flags in this task
        public ?int $violation = null, // Confirmed first-layer flags in this task
        public ?int $uncertain = null, // Reviews needing moderator judgment in this task
        public ?int $missedHarm = null, // Harmful snapshot keeps in this task
        public ?int $clean = null, // Clean snapshot keeps in this task
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
