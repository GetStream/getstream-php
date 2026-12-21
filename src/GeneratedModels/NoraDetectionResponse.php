<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class NoraDetectionResponse extends BaseModel
{
    public function __construct(
        public ?string $engine = null, // Classifier that produced the label.
        public ?string $label = null, // Original classifier label.
        public ?string $assessment = null, // Whether Nora agrees with this label. One of correct, incorrect or unsure.
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
