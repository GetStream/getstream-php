<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class GetOrCreateCallResponse extends BaseModel
{
    public function __construct(
        public ?CallResponse $call = null, // Represents a call
        /** @var array<MemberResponse>|null */
        #[ArrayOf(MemberResponse::class)]
        public ?array $members = null,
        public ?array $ownCapabilities = null,
        public ?bool $created = null,
        public ?string $duration = null,
        public ?string $ringID = null, // The ring this request sent, when it had ring: true and a ring went out. Send it back as ring_id on join, accept and reject
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
