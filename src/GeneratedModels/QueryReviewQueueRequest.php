<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class QueryReviewQueueRequest extends BaseModel
{
    public function __construct(
        public ?object $filter = null, // Filter conditions for review queue items. Accepts built-in fields (e.g. status, channel_cid, severity, recommended_action) and customer-supplied moderation_payload.custom keys: any key that is not a built-in field is matched against the item's custom moderation data (e.g. {"location_id": "loc-42"}). Use filter_config.filterable_custom_keys to discover which custom keys the app exposes as chips. content_text searches the moderated text: "$q" is a keyword search (terms ANDed, no adjacency) over the indexed tsvector, while "$eq" (or "$in" for several wordings) matches the text exactly. The exact form is unindexed, so scope it with date_range rather than running it across the whole queue.
        /** @var array<SortParamRequest>|null */
        #[ArrayOf(SortParamRequest::class)]
        public ?array $sort = null, // Sorting parameters for the results
        public ?bool $lockItems = null, // Whether to lock items for review (true), unlock items (false), or just fetch (nil)
        public ?int $lockDuration = null, // How long the items stay locked, in seconds. Defaults to 300 (5 minutes). Locks last at most 24 hours (86400), and longer durations are reduced to that. Numbers of 1,000,000 and above are read as nanoseconds (legacy).
        public ?int $lockCount = null, // Number of items to lock (1-25)
        public ?bool $statsOnly = null, // Whether to return only statistics
        public ?bool $excludeDefaultActionConfig = null,
        public ?int $limit = null,
        public ?string $next = null,
        public ?string $prev = null,
        public ?string $userID = null,
        public ?UserRequest $user = null, // User request object
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
