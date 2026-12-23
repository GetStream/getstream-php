<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * DeliverySettings is the payload for how viewers receive a livestream
 */
class DeliverySettingsResponse extends BaseModel
{
    public function __construct(
        public ?WebRTCViewersSettingsResponse $webrtcViewers = null, // Range of WebRTC viewers kept before new viewers get HLS, as stored: a field that was not set is absent
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
