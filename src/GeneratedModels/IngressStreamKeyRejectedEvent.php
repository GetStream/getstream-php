<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * This event is sent to the backend when an encoder's connection with a stream key is rejected
 */
class IngressStreamKeyRejectedEvent extends BaseModel
{
    public function __construct(
        public ?string $type = null, // The type of event: "ingress.stream_key.rejected" in this case
        public ?\DateTime $createdAt = null,
        public ?string $streamKeyID = null, // ID of the stream key
        public ?string $userID = null, // User of the stream key
        public ?string $reason = null, // Why the connection was rejected: no_binding (the stream key is not bound to a call) or call_ended (the bound call has ended; deleting a call ends it). New reasons may be added
        public ?string $callCid = null, // The call the stream key was bound to, or null
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
