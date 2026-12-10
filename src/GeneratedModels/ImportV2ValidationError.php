<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * One validation failure reason in an import file and the lines that failed with it
 */
class ImportV2ValidationError extends BaseModel
{
    public function __construct(
        public ?string $itemType = null, // Type of the failing rows, e.g. user or activity. Empty when the whole file failed
        public ?string $reason = null, // Why the rows failed
        public ?int $count = null, // Number of failures with this reason, including those not listed in lines
        public ?array $lines = null, // 1-based file lines that failed with this reason, at most 100. Empty when the whole file failed
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
