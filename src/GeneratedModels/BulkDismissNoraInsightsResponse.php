<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * How many open Nora insight cards were dismissed
 */
class BulkDismissNoraInsightsResponse extends BaseModel
{
    public function __construct(
        public ?int $dismissed = null, // Open cards dismissed by this request
        public ?string $duration = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
