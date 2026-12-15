<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Dismiss one Nora insight card
 */
class DismissNoraInsightRequest extends BaseModel
{
    public function __construct(
        public ?string $reason = null, // Why the card was dismissed, up to 500 characters. Nora reads it before writing a similar card
        public ?bool $neverAgain = null, // Never reopen this card
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
