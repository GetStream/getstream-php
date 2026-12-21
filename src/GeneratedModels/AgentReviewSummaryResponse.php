<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class AgentReviewSummaryResponse extends BaseModel
{
    public function __construct(
        public ?array $nextSteps = null, // Recommended moderator steps. Investigation can accompany any step, including mark_reviewed when content should stay as it is.
        /** @var array<NoraDetectionResponse>|null */
        #[ArrayOf(NoraDetectionResponse::class)]
        public ?array $detectionAssessments = null, // Independent results for each supported classifier label. Excludes blocklists.
        public ?string $originalVisibility = null, // Visibility at review time.
        public ?string $recommendedVisibility = null, // allow, shadow_block or remove. Check next_steps before acting.
        public ?string $confidenceLevel = null, // Low, medium or high confidence in this recommendation.
        public ?string $status = null, // done, failed, or skipped
        public ?string $flagAssessment = null, // Whether the flag matches the content. Set once the review is done
        public ?string $recommendedAction = null, // Content action for reviews without next_steps.
        public ?float $confidence = null, // Verdict confidence from 0 to 1
        public ?string $verdict = null, // What Nora concluded about the item. Set once the review is done
        public ?string $outcome = null, // What Nora did on the item. closed means Nora marked it reviewed
        public ?string $moderatorAgreement = null, // Whether the moderator who acted after the review agreed with Nora. Absent until a moderator acts
        public ?string $moderatorVerdictAgreement = null, // Whether the moderator’s final content visibility matches Nora’s recommendation
        public ?bool $fullContext = null, // True when Nora saw the full context of the item. Set once the review is done
        public ?string $skipReason = null, // Why the review was skipped or failed. Set when status is skipped or failed
        public ?NoraSkipDetailsResponse $skipDetails = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
