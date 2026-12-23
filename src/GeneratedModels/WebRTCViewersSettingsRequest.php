<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Range of WebRTC viewers to keep before new viewers get HLS. Applies while the call broadcasts HLS, to viewers whose SDK joins with HLS playback enabled. Viewers already on WebRTC are never moved
 */
class WebRTCViewersSettingsRequest extends BaseModel
{
    public function __construct(
        public ?bool $enabled = null, // Whether the range is on. Defaults to true when webrtc_viewers is sent
        public ?int $min = null, // New viewers join over WebRTC while the call has fewer WebRTC participants than this, except a viewer whose SDK asks for HLS after a failed WebRTC join. Defaults to 500
        public ?int $max = null, // New viewers get HLS once the call has this many WebRTC participants. Must be greater than or equal to min. Approximate when many viewers join at once. When omitted, Stream decides for each new viewer above min. Stream has its own limit above min, so a high max does not keep more viewers on WebRTC: raise min for that
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
