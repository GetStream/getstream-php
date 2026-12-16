<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Dismiss up to 100 open Nora insight cards
 */
class BulkDismissNoraInsightsRequest extends BaseModel
{
    public function __construct(
        public ?array $ids = null, // Insight card ids, at most 100
        public ?string $reason = null, // Why the cards were dismissed, up to 500 characters. Nora reads it before writing a similar card
        public ?bool $neverAgain = null, // Never reopen these cards
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
