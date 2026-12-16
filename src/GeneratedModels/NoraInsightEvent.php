<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * This event is sent when Nora opens an insight card or opens a closed one again
 */
class NoraInsightEvent extends BaseModel
{
    public function __construct(
        public ?string $type = null,
        public ?\DateTime $createdAt = null,
        public ?\DateTime $receivedAt = null,
        public ?object $custom = null,
        public ?string $insightID = null, // The card id
        public ?string $kind = null, // suggestion, category_spike or user_finding
        public ?string $priority = null, // low, medium, high or critical
        public ?string $title = null, // One line
        public ?string $summary = null, // What the card says
        public ?string $recommendation = null, // What Nora recommends
        public ?string $subjectType = null, // user, rule, blocklist, label or policy
        public ?string $subjectID = null, // Who or what the card is about
        public ?string $change = null, // created or reopened
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
