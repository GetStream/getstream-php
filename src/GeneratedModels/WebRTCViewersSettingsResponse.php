<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Range of WebRTC viewers kept before new viewers get HLS, as stored: a field that was not set is absent
 */
class WebRTCViewersSettingsResponse extends BaseModel
{
    public function __construct(
        public ?bool $enabled = null, // Whether the range is on. True when absent
        public ?int $min = null, // New viewers join over WebRTC while the call has fewer WebRTC participants than this, except a viewer whose SDK asks for HLS after a failed WebRTC join. 500 when absent
        public ?int $max = null, // New viewers get HLS once the call has this many WebRTC participants. When absent, Stream decides for each new viewer above min. Stream has its own limit above min, so a high max does not keep more viewers on WebRTC: raise min for that
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
