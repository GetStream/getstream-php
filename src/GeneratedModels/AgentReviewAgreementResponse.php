<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class AgentReviewAgreementResponse extends BaseModel
{
    public function __construct(
        public ?int $reviewed = null,
        public ?int $handled = null,
        public ?int $agreed = null,
        public ?int $disagreed = null,
        public ?int $reversed = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
