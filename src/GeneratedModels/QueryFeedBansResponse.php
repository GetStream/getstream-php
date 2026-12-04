<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class QueryFeedBansResponse extends BaseModel
{
    public function __construct(
        /** @var array<FeedBanResponse>|null */
        #[ArrayOf(FeedBanResponse::class)]
        public ?array $bans = null, // Feed bans matching the query
        public ?string $next = null, // Cursor for the next page
        public ?string $prev = null, // Cursor for the previous page
        public ?string $duration = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
