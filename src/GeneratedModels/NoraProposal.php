<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
/**
 * The one concrete change a Nora insight card asks a moderator to make
 */
class NoraProposal extends BaseModel
{
    public function __construct(
        public ?string $change = null, // What to change
        public ?string $target = null, // The exact name the change applies to: a blocklist name, rule name, label, policy key or user id
        public ?array $terms = null, // The exact words to add or remove, for remove_blocklist_terms, add_allowlist_terms and add_blocklist_terms
        public ?string $text = null, // The exact sentence to paste, for add_instruction, edit_rule and add_policy_label
        public ?string $action = null, // The label's new action, for change_label_action
        public ?string $setting = null, // The rule or blocklist setting to change, for change_setting
        public ?string $from = null, // The setting's current value, for change_setting
        public ?string $to = null, // The setting's new value, for change_setting
        public ?string $steps = null, // One short sentence a moderator can follow
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
