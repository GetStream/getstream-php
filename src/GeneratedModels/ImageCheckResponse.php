<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * Whether one image of a moderation check was actually moderated
 */
class ImageCheckResponse extends BaseModel
{
    public function __construct(
        public ?string $url = null, // Image URL as sent in moderation_payload.images
        public ?string $status = null, // checked: the image was moderated. not_checked: it could not be moderated, or nothing flagged it and the policy's text or QR code rules could not run on it, see reason. pending: it is moderated asynchronously; the result is in the moderation_check.completed event, which is not sent if the background check is dropped. More values may be added
        public ?string $reason = null, // Why the image was not checked: invalid_url, fetch_failed (network error or a status other than 200), unsupported_format (not a JPEG, PNG, GIF, WebP or SVG), decode_failed (corrupt image), image_too_large, moderation_failed (the moderation engine failed) or skipped (the rest of the content was bounced first). More values may be added
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
