<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class CallStatsParticipantSession extends BaseModel
{
    public function __construct(
        public ?string $userSessionID = null,
        public ?string $unifiedSessionID = null,
        public ?\DateTime $startedAt = null,
        public ?\DateTime $endedAt = null,
        public ?bool $isLive = null,
        public ?string $publisherType = null,
        public ?string $sdk = null,
        public ?string $sdkVersion = null,
        public ?string $webrtcVersion = null,
        public ?string $browser = null,
        public ?string $browserVersion = null,
        public ?string $currentIp = null,
        public ?string $currentSfu = null,
        public ?float $distanceToSfuKilometers = null,
        public ?CallStatsLocation $location = null,
        public ?PublishedTrackFlags $publishedTracks = null,
        public ?int $cqScore = null,
        public ?string $cqGrade = null,
        public ?int $jitterMs = null,
        public ?int $latencyMs = null,
        public ?int $freezesDurationMs = null,
        public ?string $os = null,
        public ?string $ingress = null,
        public ?int $cqNetworkScore = null,
        public ?array $cqAffectedBy = null,
        public ?float $estimatedListeningQuality = null, // Estimated listening quality of the audio this session received, on the 1-5 MOS scale. An estimate from the client's received-audio statistics (concealment and jitter-buffer delay), calibrated against a perceptual reference; time in which the session should have received audio and got none scores 1. It covers the network and the receiver's jitter buffer only, not echo, noise, the microphone, the device or the delay. Missing with less than 10 s of received audio.
        public ?int $estimatedMouthToEarMs = null, // Estimated delay from the publisher's microphone to this session's speaker, in milliseconds: half of each side's round trip to its SFU, the receiver's jitter-buffer delay and a fixed 30 ms. A lower bound: it leaves out the link between SFUs and the devices' own audio buffers.
        public ?int $listeningNoAudioSeconds = null, // Seconds in which the session should have received audio and got none, scored as 1 in estimated_listening_quality.
        /** @var array<CallStatsListeningStream>|null */
        #[ArrayOf(CallStatsListeningStream::class)]
        public ?array $listeningStreams = null, // Estimated listening quality per received audio stream, after the session has left.
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
