<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class Quality extends BaseModel
{
    public function __construct(
        /** @deprecated */
        public ?ScoreBands $scoreBandsByConnectionPct = null,
        /** @deprecated */
        public ?ScoreBands $scoreBandsByWatchTimePct = null,
        public ?float $p5QualityScore = null,
        public ?float $p50QualityScore = null,
        public ?Percentiles $connectionAvgJitterMs = null,
        public ?Percentiles $connectionAvgLatencyMs = null,
        /** @deprecated */
        /** @var array<Incident>|null */
        #[ArrayOf(Incident::class)]
        public ?array $interruptionIncidents = null, // Windows where many viewers were interrupted at once, host-side restarts included. Deprecated: Use delivery_incidents and source_incidents, which split these incidents in two.
        public ?float $viewerInterruptionRatePct = null,
        public ?string $viewerInterruptionNote = null,
        public ?GradeShares $gradeSharesByConnectionPct = null,
        public ?GradeShares $gradeSharesByWatchTimePct = null,
        /** @var array<Incident>|null */
        #[ArrayOf(Incident::class)]
        public ?array $deliveryIncidents = null, // The interruption incidents not caused by the host: viewers interrupted at once by delivery.
        /** @var array<Incident>|null */
        #[ArrayOf(Incident::class)]
        public ?array $sourceIncidents = null, // The interruption incidents caused by the host's own restart: viewers rejoined in sync while the host's stream restarted on an SFU that stayed up.
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
