<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Configuration for editing the text of an activity or comment. Only text changes; author, custom data and attachments are kept.
 */
class EditContentRequestPayload extends BaseModel
{
    public function __construct(
        public ?string $text = null, // New text for the activity or comment, at most 10,000 characters
        public ?string $reason = null, // Reason for the edit
        public ?string $entityID = null, // ID of the activity or comment to edit (alternative to item_id)
        public ?string $entityType = null, // Type of the entity. Optional: edit_activity takes only stream:feeds:v3:activity and edit_comment only stream:feeds:v3:comment, which are also the defaults
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
