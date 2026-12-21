<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class SubmitActionRequest extends BaseModel
{
    public function __construct(
        public ?string $itemID = null, // UUID of the review queue item to act on
        public ?string $actionType = null, // Type of moderation action to perform. One of: mark_reviewed, delete_message, delete_activity, delete_comment, edit_activity, edit_comment, delete_reaction, delete_poll, delete_poll_option, delete_poll_answer, ban, custom, unban, restore, delete_user, delete_user_messages, unblock, block, shadow_block, unmask, kick_user, end_call, escalate, de_escalate, agent_recommendation
        public ?string $appealID = null, // UUID of the appeal to act on (required for reject_appeal, optional for other actions)
        public ?DeleteMessageRequestPayload $deleteMessage = null, // Configuration for message deletion action
        public ?DeleteActivityRequestPayload $deleteActivity = null, // Configuration for activity deletion action
        public ?DeleteCommentRequestPayload $deleteComment = null, // Configuration for comment deletion action
        public ?EditContentRequestPayload $editActivity = null, // Configuration for editing the text of an activity or comment. Only text changes; author, custom data and attachments are kept.
        public ?EditContentRequestPayload $editComment = null, // Configuration for editing the text of an activity or comment. Only text changes; author, custom data and attachments are kept.
        public ?DeletePollRequestPayload $deletePoll = null, // Configuration for poll deletion action. Poll deletion is always permanent.
        public ?DeletePollOptionRequestPayload $deletePollOption = null, // Configuration for deleting the single poll option a review item was raised for. Deletion is permanent; the rest of the poll is kept.
        public ?DeletePollAnswerRequestPayload $deletePollAnswer = null, // Configuration for deleting the free-text poll answer a review item was raised for. Chat polls only. Deletion is permanent; the poll and other votes are kept.
        public ?DeleteReactionRequestPayload $deleteReaction = null, // Configuration for reaction deletion action
        public ?DeleteUserRequestPayload $deleteUser = null, // Configuration for user deletion action
        public ?DeleteUserMessagesRequestPayload $deleteUserMessages = null, // Configuration for deleting all of a user's chat messages without banning them or deleting their account
        public ?MarkReviewedRequestPayload $markReviewed = null, // Configuration for mark reviewed action
        public ?BanActionRequestPayload $ban = null, // Configuration for ban moderation action
        public ?CustomActionRequestPayload $custom = null, // Configuration for custom moderation action
        public ?UnbanActionRequestPayload $unban = null, // Configuration for unban moderation action
        public ?RestoreActionRequestPayload $restore = null, // Configuration for restore action. State-aware: reverses whichever of a delete, a block, or a shadow block currently applies to the content (including both a delete and a block/shadow block at once).
        /** @deprecated */
        public ?UnblockActionRequestPayload $unblock = null, // Deprecated: Use restore instead, which now also reverses a block or shadow block. Configuration for unblock action.
        public ?BlockActionRequestPayload $block = null, // Configuration for block action
        public ?ShadowBlockActionRequestPayload $shadowBlock = null, // Configuration for shadow block action
        public ?BypassActionRequest $bypass = null,
        public ?RejectAppealRequestPayload $rejectAppeal = null, // Configuration for rejecting an appeal
        public ?FlagRequest $flag = null,
        public ?EscalatePayload $escalate = null, // Configuration for escalation action
        public ?AgentRecommendationPayload $agentRecommendation = null,
        public ?string $userID = null,
        public ?UserRequest $user = null, // User request object
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
