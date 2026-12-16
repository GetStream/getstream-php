<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class QueryChannelsRequest extends BaseModel
{
    public function __construct(
        public ?object $filterConditions = null, // Filter conditions to apply to the query
        /** @var array<SortParamRequest>|null */
        #[ArrayOf(SortParamRequest::class)]
        public ?array $sort = null, // List of sort parameters
        public ?bool $state = null, // Whether to update channel state or not
        public ?int $messageLimit = null, // Number of messages to limit
        public ?int $memberLimit = null, // Number of members to limit
        public ?int $limit = null, // Number of channels to limit
        public ?int $offset = null, // Channel pagination offset
        public ?string $predefinedFilter = null, // ID of a predefined filter to use instead of filter_conditions
        public ?object $filterValues = null, // Values to interpolate into the predefined filter template
        public ?object $sortValues = null,
        public ?array $memberCustomInclude = null, // Top-level keys of the message sender's channel-member custom data to include under member.custom (max 8 keys, 64 chars each)
        public ?bool $includeActiveMemberCount = null, // Whether to include active_member_count for each channel
        public ?string $userID = null,
        public ?UserRequest $user = null, // User request object
        public ?string $pagination = null, // Set to "cursor" to page with keyset cursors (next and prev) instead of offset. Passing next or prev implies it. Cannot be combined with offset
        public ?string $next = null, // Cursor returned as next by a previous cursor-paginated response; fetches the following page. Cannot be combined with prev or offset
        public ?string $prev = null, // Cursor returned as prev by a previous cursor-paginated response; fetches the preceding page. Cannot be combined with next or offset
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
