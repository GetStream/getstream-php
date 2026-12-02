<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Request to bind a stream key to a call, replacing any previous binding
 */
class BindIngressStreamKeyRequest extends BaseModel
{
    public function __construct(
        public ?string $callType = null, // Type of the call
        public ?string $callID = null, // ID of the call
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
