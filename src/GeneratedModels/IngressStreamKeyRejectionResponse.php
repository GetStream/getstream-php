<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Last rejection of a stream key
 */
class IngressStreamKeyRejectionResponse extends BaseModel
{
    public function __construct(
        public ?string $reason = null, // Why the connection was rejected: no_binding or call_ended. New reasons may be added
        public ?\DateTime $at = null, // When the connection was rejected
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
