<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * The app's call types with their call session counts over the last 30 UTC days
 */
class GetCallTypeSessionCountsResponse extends BaseModel
{
    public function __construct(
        public ?string $duration = null,
        public ?string $firstDay = null, // First UTC day of the window, YYYY-MM-DD
        public ?string $lastDay = null, // Last UTC day of the window (yesterday), YYYY-MM-DD
        public ?int $countedDays = null, // How many days of the window have been counted. Counts run once a day after the day closes, so 0 means no counts yet and a call type's zeros only mean no sessions for the days counted
        /** @var array<CallTypeSessionCounts>|null */
        #[ArrayOf(CallTypeSessionCounts::class)]
        public ?array $callTypes = null, // Every call type of the app, built-in ones included, plus any other call type with sessions in the window. Sorted by sessions, most first
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
