<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class LabelResultAgentReviewResponse extends BaseModel
{
    public function __construct(
        public ?string $status = null, // Only completed reviews appear. A done review has a verdict. Skipped and failed reviews have none.
        public ?string $kind = null, // labelled when the classifier flagged the content, snapshot when the result is a clean snapshot row the classifier let through
        public ?string $verdict = null, // Whether the content should have been flagged. violation and false_positive judge a labelled result, missed_harm and clean a snapshot result, uncertain either. Set once the review is done
        public ?string $reason = null, // Why the agent reviewer reached the verdict. It can quote or paraphrase the moderated content. Set once the review is done
        public ?array $evidence = null, // Exact quotes from the moderated content that support the verdict. Set once the review is done
        public ?string $skipReason = null, // Why the result was not reviewed. Set when status is skipped
        public ?\DateTime $reviewedAt = null, // When the agent reviewer reached the verdict. Set once the review is done
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
