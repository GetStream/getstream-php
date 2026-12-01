<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class ExportUsersRequest extends BaseModel
{
    public function __construct(
        public ?array $userIds = null,
        public ?array $channelCids = null, // Limit the export to these channels, in type:id form (at most 100, not empty). Without it every channel of the users is exported.
        public ?\DateTime $messagesFrom = null, // Start of the message window, inclusive: messages with created_at >= messages_from are exported. Reactions are selected by the time they were added, in the same window.
        public ?\DateTime $messagesTo = null, // End of the message window, exclusive: messages with created_at < messages_to are exported. Must be after messages_from. When any of channel_cids, messages_from or messages_to is set, calls are omitted from the export.
        public ?bool $redactIds = null, // Replace other users' IDs and channel IDs in the export file with deterministic placeholders (user-<hash>, conversation-<hash>) derived from redact_salt, so the same ID maps to the same placeholder across files exported with the same salt. The exported user's own ID is kept. IDs are replaced wherever they appear (structured fields, custom data, attachment URLs, message text) once the export knows them. The export knows a user from the exported records: users the exported user mentioned, and users who pinned or deleted their messages or created their polls or calls; channel members are not loaded. Requires redact_salt and exactly one entry in user_ids. Limits: IDs shorter than 8 characters are replaced only when they are the whole string value, and an ID first seen after a record was written is not replaced in that earlier record.
        public ?string $redactSalt = null, // Secret used to derive the placeholders (at most 255 characters). Required with redact_ids and rejected without it.
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
