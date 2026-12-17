<?php

declare(strict_types=1);

namespace GetStream\GeneratedModels;
class KeyframeConfigResponse extends BaseModel
{
    public function __construct(
        public ?float $framesPerSecond = null, // Frames sampled per second of video for keyframe moderation. 0 or omitted uses 1.0; otherwise between 0.017 and 1.0, or up to 10 with strategy scene_change. The frame budget (100 frames by default) caps the frames scored: uniform sampling, and scene_change at 1.0 or less, spread it evenly over the video; scene_change above 1.0 scores up to that many changed frames and redoes a video with uniform sampling when it has more
        public ?string $strategy = null, // How sampled frames are chosen for scoring. uniform (default) scores every sampled frame; scene_change scores a sampled frame only when the scene changed, it is the first frame, or 10 s passed since the last scored frame
        public ?bool $earlyStop = null, // Stop scoring frames once one reaches the highest action the video rules can produce. The video's action is the same as scoring every frame, but its labels and per-frame results cover only the frames scored. Has no effect while a moderation rule has a video_content, video_rule or ocr_content condition, since those read the labels or text of every frame. Defaults to false
    ) {
    }

    // BaseModel automatically handles jsonSerialize(), toArray(), and fromJson() using constructor types!
    // Use #[JsonKey('user_id')] to override field names if needed.
}
