<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Query a feed's current bans, ordered by creation time descending and target user ID descending. Returns active bans by default; unbanned records are not retained.
 */
class QueryFeedBansRequest extends BaseModel
{
    public function __construct(
        public ?string $targetUserID = null, // Optionally restrict results to this exact user ID
        public ?bool $includeExpired = null, // Include expired bans in addition to active bans. Defaults to false.
        public ?int $limit = null, // Page size. Defaults to 25; maximum 100.
        public ?string $next = null, // Cursor for the next page
        public ?string $prev = null, // Cursor for the previous page
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
