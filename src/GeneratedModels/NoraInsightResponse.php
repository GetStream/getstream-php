<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * One Nora insight card
 */
class NoraInsightResponse extends BaseModel
{
    public function __construct(
        public ?string $id = null, // Card id
        public ?string $kind = null, // Detector kind that wrote the card
        public ?string $fingerprint = null, // Stable key of the card's subject
        public ?string $subjectType = null, // user, rule, blocklist, label or policy
        public ?string $subjectID = null, // User id, rule id, blocklist name, label or policy key
        public ?string $category = null, // What is wrong, in the policy's own terms
        public ?string $title = null, // One line
        public ?string $summary = null, // Nora's explanation in plain words, one or two sentences
        public ?string $recommendation = null, // What Nora recommends
        public ?string $priority = null, // How soon a person should look: low, medium, high or critical. Empty on a card written before priority existed
        public ?NoraEvidence $evidence = null, // What a Nora insight card is based on and the change it proposes
        public ?string $status = null, // open, dismissed, applied or resolved
        public ?string $dismissReason = null, // Why the card was dismissed
        public ?bool $neverAgain = null, // The card is never reopened
        public ?string $reviewQueueItemID = null, // The Users queue item a user finding opened
        public ?\DateTime $createdAt = null, // When the card was first opened
        public ?\DateTime $updatedAt = null, // When the card last changed
        public ?\DateTime $lastSeenAt = null, // When a run last found the subject over the bar
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
