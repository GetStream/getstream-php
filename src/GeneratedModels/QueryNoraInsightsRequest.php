<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Page of Nora insight cards, newest created first
 */
class QueryNoraInsightsRequest extends BaseModel
{
    public function __construct(
        public ?array $ids = null, // Only these insight IDs, within this app and the enabled detector kinds
        public ?string $kind = null, // Only cards of this detector kind, such as user_finding, suggestion or category_spike. Do not set this together with kinds
        public ?array $kinds = null, // Only cards of these detector kinds. Do not set this together with kind
        public ?array $status = null, // Only cards in these statuses: open, dismissed, applied, resolved
        public ?int $limit = null, // How many cards to return, 0 to 100. Defaults to 25
        public ?string $next = null, // Cursor for the next page
        public ?string $prev = null, // Cursor for the previous page
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
