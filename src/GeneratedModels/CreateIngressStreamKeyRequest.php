<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Request to create a stream key
 */
class CreateIngressStreamKeyRequest extends BaseModel
{
    public function __construct(
        public ?string $id = null, // ID of the stream key, chosen by you. Using the user's ID lets you address the key without storing anything
        public ?string $userID = null, // User the stream joins the call as. Use a dedicated user per stream key
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
