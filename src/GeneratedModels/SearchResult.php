<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class SearchResult extends BaseModel
{
    public function __construct(
        public ?SearchResultMessage $message = null,
        public ?array $matchedTerms = null, // Lowercased, deduplicated terms from the message text that matched the search query. Clients should highlight whole-word occurrences ignoring case, treating punctuation (including `_`, but not apostrophes) as a separator, and use plain substring matching for languages written without spaces (Chinese, Japanese, Thai).
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
