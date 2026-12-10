<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * The validation failures of one import file, grouped by reason
 */
class ImportV2FileValidationErrors extends BaseModel
{
    public function __construct(
        public ?string $file = null, // Path of the file in the import source
        public ?int $total = null, // Number of failing rows recorded for the file
        public ?bool $stoppedEarly = null, // Validation of the file stopped early, or its failures were too many to summarise in full, so the file may hold more failing rows than total
        /** @var array<ImportV2ValidationError>|null */
        #[ArrayOf(ImportV2ValidationError::class)]
        public ?array $errors = null, // One entry per distinct reason, in order of first failing line. At most 50 reasons are listed per import, so a file can have total > 0 and no entries
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
