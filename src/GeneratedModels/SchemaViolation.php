<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * One way a message or reaction breaks its schema or a frozen field
 */
class SchemaViolation extends BaseModel
{
    public function __construct(
        public ?string $path = null, // JSON Pointer to the offending location in the validated document
        public ?string $rule = null, // The schema keyword that failed
        public ?string $message = null, // Human-readable explanation of the violation
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
