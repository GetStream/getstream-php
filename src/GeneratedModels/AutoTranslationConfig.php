<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Auto translation settings. Unset fields take the default on a channel type and keep the channel type's value in config overrides.
 */
class AutoTranslationConfig extends BaseModel
{
    public function __construct(
        public ?DetectMemberLanguagesConfig $detectMemberLanguages = null, // How auto translation picks target languages from the languages of the channel's members
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
