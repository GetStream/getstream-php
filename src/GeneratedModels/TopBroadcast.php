<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class TopBroadcast extends BaseModel
{
    public function __construct(
        public ?string $callCid = null,
        public ?int $peakConcurrentViewers = null,
        public ?float $hoursWatched = null,
        /** @deprecated */
        public ?float $poorPct = null, // Share of the broadcast's scored connections under 70. Deprecated: Use unstable_pct, the same value.
        public ?float $unstablePct = null, // Share of the broadcast's scored connections under 70 (below grade B).
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
