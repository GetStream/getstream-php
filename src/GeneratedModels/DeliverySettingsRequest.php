<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Controls how viewers receive a livestream
 */
class DeliverySettingsRequest extends BaseModel
{
    public function __construct(
        public ?WebRTCViewersSettingsRequest $webrtcViewers = null, // Range of WebRTC viewers to keep before new viewers get HLS. Applies while the call broadcasts HLS, to viewers whose SDK joins with HLS playback enabled. Viewers already on WebRTC are never moved
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
