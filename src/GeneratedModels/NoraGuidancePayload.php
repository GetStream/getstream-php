<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class NoraGuidancePayload extends BaseModel
{
    public function __construct(
        public ?string $instructions = null,
        /** @var array<NoraSkillPayload>|null */
        #[ArrayOf(NoraSkillPayload::class)]
        public ?array $skills = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
