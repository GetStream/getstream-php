<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * TranscodingSettings is the payload for server-side WebRTC transcoding settings
 */
class TranscodingSettingsResponse extends BaseModel
{
    public function __construct(
        public ?string $mode = null, // the resolved server-side WebRTC transcoding mode for the call
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
