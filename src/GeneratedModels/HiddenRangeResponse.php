<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * A created_at range of messages hidden by the rewinds of an agent channel. The bounds have microsecond precision and the first message sent after a rewind can be 1µs after `to`: compare them with message created_at at microsecond precision or finer, never through a millisecond date
 */
class HiddenRangeResponse extends BaseModel
{
    public function __construct(
        public ?\DateTime $from = null, // Lower bound: the created_at of the message a rewind rewound to. Hidden only when `from_inclusive` is true
        public ?\DateTime $to = null, // Upper bound, always hidden: a message created after it is visible
        public ?bool $fromInclusive = null, // Whether a message created exactly at `from` is hidden too
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
