<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class RuleBuilderCondition extends BaseModel
{
    public function __construct(
        public ?string $type = null,
        public ?float $confidence = null,
        public ?TextRuleParameters $textRuleParams = null,
        public ?ImageRuleParameters $imageRuleParams = null,
        public ?VideoRuleParameters $videoRuleParams = null,
        public ?UserRuleParameters $userRuleParams = null,
        public ?ContentCountRuleParameters $contentCountRuleParams = null,
        public ?ChannelMessageCountRuleParameters $channelMessageCountRuleParams = null,
        public ?FlagCountRuleParameters $userFlagCountRuleParams = null,
        public ?FlagCountRuleParameters $contentFlagCountRuleParams = null,
        public ?UserIdenticalContentCountParameters $userIdenticalContentCountParams = null,
        public ?FloodIdenticalRuleParameters $floodIdenticalParams = null,
        public ?FloodSimilarRuleParameters $floodSimilarParams = null,
        public ?ContentCustomPropertyCountParameters $contentCustomPropertyCountParams = null,
        public ?ContentCustomPropertyParameters $contentCustomPropertyParams = null,
        public ?ContentCountryCodeParameters $contentCountryCodeParams = null,
        public ?IPContentCountRuleParameters $ipContentCountRuleParams = null,
        public ?IPFlagCountRuleParameters $ipFlagCountRuleParams = null,
        public ?TextContentParameters $textContentParams = null,
        public ?ImageContentParameters $imageContentParams = null,
        public ?VideoContentParameters $videoContentParams = null,
        public ?OCRContentParameters $ocrContentParams = null,
        public ?UserCreatedWithinParameters $userCreatedWithinParams = null,
        public ?UserCustomPropertyParameters $userCustomPropertyParams = null,
        public ?UserRoleParameters $userRoleParams = null,
        public ?KeyframeRuleParameters $keyframeRuleParams = null,
        public ?KeyframeOCRRuleParameters $keyframeOcrRuleParams = null,
        public ?ClosedCaptionRuleParameters $closedCaptionRuleParams = null,
        public ?CallTypeRuleParameters $callTypeRuleParams = null,
        public ?CallCustomPropertyParameters $callCustomPropertyParams = null,
        public ?CallViolationCountParameters $callViolationCountParams = null,
        public ?UserReactionCountRuleParameters $userReactionCountParams = null,
        public ?UserIdenticalImageCountParameters $userIdenticalImageCountParams = null,
        public ?UserChannelCountRuleParameters $userChannelCountParams = null,
        public ?UserChannelBanCountRuleParameters $userChannelBanCountParams = null,
        public ?IntentRuleParameters $intentRuleParams = null, // intent_rule params: policy intent topic label and the minimum final score (1-100) that fires the condition
        public ?AppChannelCountParameters $appChannelCountParams = null, // app_channel_count params: fires when the app creates at least threshold distinct channels within time_window
        public ?AppMessageCountParameters $appMessageCountParams = null, // app_message_count params: fires when the app sends at least threshold chat messages within time_window
        public ?SplitMessageParameters $splitMessageParams = null, // split_message params: how a user's recent short messages in a channel are joined, and the blocklists and LLM labels the joined text is matched against
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
