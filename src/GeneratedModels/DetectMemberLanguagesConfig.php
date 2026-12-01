<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * How auto translation picks target languages from the languages of the channel's members
 */
class DetectMemberLanguagesConfig extends BaseModel
{
    public function __construct(
        public ?int $maxLanguages = null, // Number of most common member languages to translate into, next to the channel's auto_translation_language. The author's language is skipped without picking another. Between 1 and 5, defaults to 2
        public ?int $minMemberShare = null, // Percentage of all channel members that must have that language set for it to be picked. Between 0 and 100, defaults to 0
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
