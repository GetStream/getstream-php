<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class AIVideoConfigRequest extends BaseModel
{
    public function __construct(
        public ?bool $async = null,
        public ?bool $enabled = null,
        /** @var array<AWSRekognitionRule>|null */
        #[ArrayOf(AWSRekognitionRule::class)]
        public ?array $rules = null,
        public ?KeyframeConfigRequest $keyframeConfig = null,
        /** @var array<OCRRule>|null */
        #[ArrayOf(OCRRule::class)]
        public ?array $ocrRules = null,
        /** @var array<BodyguardRule>|null */
        #[ArrayOf(BodyguardRule::class)]
        public ?array $ocrSeverityRules = null,
        public ?AIAudioConfigRequest $audioConfig = null,
        public ?LLMConfig $llmConfig = null,
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
