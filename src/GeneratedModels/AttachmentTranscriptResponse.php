<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class AttachmentTranscriptResponse extends BaseModel
{
    public function __construct(
        public ?string $status = null, // pending while the recording is queued for transcription, then completed (with text) or failed (with error). Transcripts stored before the status existed have none
        public ?string $text = null, // Transcribed text of the recording
        /** @var array<TranscriptLanguageResponse>|null */
        #[ArrayOf(TranscriptLanguageResponse::class)]
        public ?array $languages = null, // Languages detected in the recording
        public ?string $error = null, // Why the recording could not be transcribed: too_large, unsupported_format or unavailable. Treat unknown values as unavailable
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
