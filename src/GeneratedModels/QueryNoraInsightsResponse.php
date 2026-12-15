<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Nora insight cards, newest created first
 */
class QueryNoraInsightsResponse extends BaseModel
{
    public function __construct(
        /** @var array<NoraInsightResponse>|null */
        #[ArrayOf(NoraInsightResponse::class)]
        public ?array $insights = null, // The cards of this page
        public ?array $availableKinds = null, // Insight types this app can filter to, apart from user findings
        public ?string $next = null, // Cursor for the next page. Absent on the last page
        public ?string $prev = null, // Cursor for the previous page. Absent on the first page
        public ?string $duration = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
