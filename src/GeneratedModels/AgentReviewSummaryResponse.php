<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class AgentReviewSummaryResponse extends BaseModel
{
    public function __construct(
        public ?string $status = null, // done, failed, or skipped
        public ?string $flagAssessment = null, // Whether the flag matches the content. Set once the review is done
        public ?string $recommendedAction = null, // The action Nora recommends. Set once the review is done
        public ?float $confidence = null, // Verdict confidence from 0 to 1
        public ?string $verdict = null, // What Nora concluded about the item. Set once the review is done
        public ?string $outcome = null, // What Nora did on the item. closed means Nora marked it reviewed
        public ?string $moderatorAgreement = null, // Whether the moderator who acted after the review agreed with Nora. Absent until a moderator acts
        public ?string $moderatorVerdictAgreement = null, // Whether the moderator’s decisive content action agrees with Nora’s verdict
        public ?bool $fullContext = null, // True when Nora saw the full context of the item. Set once the review is done
        public ?string $skipReason = null, // Why the review was skipped or failed. Set when status is skipped or failed
        public ?NoraSkipDetailsResponse $skipDetails = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
