<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class BroadcastDailyRollup extends BaseModel
{
    public function __construct(
        public ?string $schemaVersion = null,
        public ?string $day = null,
        public ?string $note = null,
        public ?int $broadcasts = null,
        public ?float $hoursWatched = null,
        public ?int $uniqueViewersSum = null,
        public ?int $maxPeakConcurrentViewers = null,
        /** @deprecated */
        public ?PoorByCause $poorViewersByCause = null,
        public ?int $sourceDrops = null,
        public ?int $deadAirS = null,
        /** @deprecated */
        public ?int $incidentWindows = null, // Number of the day's interruption incidents, host-side restarts included. Deprecated: Use delivery_incident_windows and source_incident_windows, which split this count in two.
        /** @var array<TopBroadcast>|null */
        #[ArrayOf(TopBroadcast::class)]
        public ?array $topBroadcasts = null,
        public ?int $broadcastsWithScreenshare = null,
        public ?RollupReceivedResolution $receivedResolution = null,
        public ?UnstableByCause $unstableViewersByCause = null,
        public ?int $deliveryIncidentWindows = null, // Number of the day's quality.delivery_incidents.
        public ?int $sourceIncidentWindows = null, // Number of the day's quality.source_incidents.
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
