<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class CallStatsParticipantCounts extends BaseModel
{
    public function __construct(
        public ?int $participants = null,
        public ?int $sessions = null,
        public ?int $liveSessions = null,
        public ?int $publishers = null,
        public ?int $cqScore = null,
        public ?int $peakConcurrentUsers = null,
        public ?int $peakConcurrentSessions = null,
        public ?int $totalParticipantDuration = null,
        public ?int $sfusUsed = null,
        public ?int $averageJitterMs = null,
        public ?int $averageLatencyMs = null,
        public ?int $maxFreezesDurationMs = null,
        public ?int $callEventCount = null,
        public ?int $minUserRating = null,
        public ?float $avgUserRating = null,
        public ?string $cqGrade = null,
        public ?int $cqNetworkScore = null,
        public ?array $cqAffectedBy = null,
        public ?int $cqStablePct = null,
        public ?int $usersFailedToJoin = null,
        public ?int $failedJoinAttempts = null,
        public ?float $estimatedListeningQuality = null, // Listening-time-weighted mean of the users' estimated listening quality, 1-5. It covers the network and the receiver's jitter buffer only, not echo, noise, the microphone, the device or the delay.
        public ?int $listeningQualityBelowFairPct = null, // Share (0-100) of the scored listening time made of time without audio, plus the received audio of users whose received audio as a whole was estimated below fair (3.6). It is not the share of time in which audio was below fair: a user whose audio was estimated fair or better overall adds only their time without audio.
        public ?int $listeningQualityUsers = null, // Number of users with an estimated listening quality.
        public ?int $listeningQualityBelowFairUsers = null, // Number of users whose estimated listening quality was below fair (3.6).
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
