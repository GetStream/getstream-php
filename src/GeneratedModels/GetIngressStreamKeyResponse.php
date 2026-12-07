<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Response containing the stream key and its secret
 */
class GetIngressStreamKeyResponse extends BaseModel
{
    public function __construct(
        public ?IngressStreamKeyResponse $streamKey = null, // A stream key for the static RTMP ingest URL. The secret is returned only by the create and get endpoints
        public ?string $secret = null, // The stream key's secret, pasted into the encoder's Stream Key field
        public ?string $ingestUrl = null, // The app's ingest URL, pasted into the encoder's Server field
        public ?string $duration = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
