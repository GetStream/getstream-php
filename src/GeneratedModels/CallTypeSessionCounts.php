<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * One call type's call session counts over the window
 */
class CallTypeSessionCounts extends BaseModel
{
    public function __construct(
        public ?string $callType = null, // The call type name
        public ?int $sessions = null, // Call sessions that ended in the window
        public ?int $broadcastLikeSessions = null, // Sessions that look like a broadcast: at least one publisher, at least three participants, and no more publishers than half of the participants
        public ?int $maxDailySessions = null, // Sessions of the busiest single UTC day in the window
        public ?int $daysWithSessions = null, // Number of UTC days in the window with at least one session
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
