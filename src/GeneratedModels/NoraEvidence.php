<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * What a Nora insight card is based on and the change it proposes
 */
class NoraEvidence extends BaseModel
{
    public function __construct(
        /** @var array<NoraEvidenceItem>|null */
        #[ArrayOf(NoraEvidenceItem::class)]
        public ?array $assessmentReferences = null, // Source references cited by the assessment
        public ?string $guidanceHash = null,
        public ?Assessment $assessment = null,
        public ?string $team = null, // Evidence team scope
        public ?string $policyKey = null,
        public ?int $count = null, // The card's strength: how many items it is based on
        public ?array $relatedSubjects = null,
        public ?int $moderatorConfirmed = null, // Items with a moderator action matching the prior Nora recommendation
        public ?int $moderatorDisagreed = null, // Items with a moderator action differing from the prior Nora recommendation
        public ?bool $noraOnly = null, // No moderator decides these items
        public ?int $distinctDays = null, // Days the items fall on
        public ?int $windowDays = null, // Days the detector read
        public ?array $matchedTerms = null, // The blocklist terms that matched most often
        /** @var array<NoraMetric>|null */
        #[ArrayOf(NoraMetric::class)]
        public ?array $metrics = null, // Up to 2 figures the card shows
        public ?NoraLink $link = null,
        public ?NoraLink $subjectLink = null,
        public ?NoraLink $reviewLink = null,
        /** @var array<NoraEvidenceItem>|null */
        #[ArrayOf(NoraEvidenceItem::class)]
        public ?array $items = null, // Up to 10 examples
        public ?array $affectedRecordIds = null, // Exact source record IDs when the finding can enumerate them
        public ?NoraProposal $proposal = null, // The one concrete change a Nora insight card asks a moderator to make
        public ?string $promptVersion = null, // The write-up prompt the card was written with
        public ?string $assessmentHash = null,
        public ?\DateTime $assessmentAt = null,
        public ?int $assessmentCount = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
