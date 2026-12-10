<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class ImportV2TaskItem extends BaseModel
{
    public function __construct(
        public ?string $id = null,
        public ?int $appPk = null,
        public ?string $product = null,
        public ?int $state = null,
        public ?ImportV2TaskSettings $settings = null,
        public ?object $result = null,
        public ?\DateTime $createdAt = null,
        public ?\DateTime $updatedAt = null,
        /** @var array<ImportV2FileValidationErrors>|null */
        #[ArrayOf(ImportV2FileValidationErrors::class)]
        public ?array $validationErrors = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
