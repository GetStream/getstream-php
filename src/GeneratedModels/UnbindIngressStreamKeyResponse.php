<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Response confirming the stream key was unbound
 */
class UnbindIngressStreamKeyResponse extends BaseModel
{
    public function __construct(
        public ?string $duration = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
