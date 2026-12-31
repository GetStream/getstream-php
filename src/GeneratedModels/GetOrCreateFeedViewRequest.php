<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class GetOrCreateFeedViewRequest extends BaseModel
{
    public function __construct(
        /** @var array<ActivitySelectorConfig>|null */
        #[ArrayOf(ActivitySelectorConfig::class)]
        public ?array $activitySelectors = null, // Configuration for activity selectors. Logically identical selectors are rejected.
        public ?RankingConfig $ranking = null,
        public ?AggregationConfig $aggregation = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
