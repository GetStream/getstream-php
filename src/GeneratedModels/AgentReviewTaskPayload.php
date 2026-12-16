<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * A task of the moderation agent reviewer. The review_queue task uses the reviewer's policies and rule_ids.
 */
class AgentReviewTaskPayload extends BaseModel
{
    public function __construct(
        public ?string $type = null, // review_queue reviews flagged review queue items and call rule fires. find_missed_violations samples allowed Chat messages and flags possible missed violations for moderators. labels reviews stored label results the classifier flagged with an action other than keep, and label snapshot samples. insights finds patterns across Nora's reviews and suggests fixes, where insights are available to the app.
        public ?bool $enabled = null, // Turns the task on. Defaults to false for find_missed_violations and true for other task entries.
        public ?string $whenSure = null, // review_queue only. leave records each verdict as a recommendation for moderators. close marks an item reviewed at min_confidence or above only when the verdict clears a first-layer flag as a false positive (keep) or confirms a first-layer removal, and records or escalates the rest.
        public ?float $minConfidence = null, // Only with when_sure close: the minimum verdict confidence (0-1) to close an item. Defaults to 0.9.
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
