<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class RefreshGuestRequest extends BaseModel
{
    public function __construct(
        public ?string $token = null, // Previous guest access token (may also be supplied in the Authorization header)
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
