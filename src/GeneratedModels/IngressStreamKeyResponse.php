<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * A stream key for the static RTMP ingest URL. The secret is returned only by the create and get endpoints
 */
class IngressStreamKeyResponse extends BaseModel
{
    public function __construct(
        public ?string $id = null, // Unique identifier of the stream key
        public ?string $userID = null, // User the stream joins the call as
        public ?string $boundCallCid = null, // CID of the call the stream key is bound to, or null
        public ?\DateTime $boundAt = null, // When the stream key was last bound
        public ?\DateTime $lastUsedAt = null, // When an encoder last connected with this stream key
        public ?IngressStreamKeyRejectionResponse $lastRejection = null, // Last rejection of a stream key
        public ?\DateTime $createdAt = null, // Creation timestamp
        public ?\DateTime $updatedAt = null, // Last update timestamp
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
