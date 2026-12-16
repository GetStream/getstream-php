<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Estimated listening quality of one received audio stream.
 */
class CallStatsListeningStream extends BaseModel
{
    public function __construct(
        public ?string $publisherUserSessionID = null, // The session that published the stream, when known.
        public ?int $ssrc = null,
        public ?float $estimatedListeningQuality = null, // Estimated listening quality of this stream alone, 1-5. It covers the network and the receiver's jitter buffer only, not echo, noise, the microphone, the device or the delay.
        public ?int $estimatedMouthToEarMs = null, // Estimated mouth-to-ear delay of this stream in milliseconds, when the publisher's round trip time is known.
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
