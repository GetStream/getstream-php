<?php

namespace GetStream\Generated;

use GetStream\StreamResponse;
use GetStream\Exceptions\StreamException;
use GetStream\GeneratedModels;

/**
 * Generated Feed methods from OpenAPI specification
 * 
 * This trait contains auto-generated feed-related methods.
 * Include this trait in your Feed class to add these methods.
 */
trait FeedMethods
{
    /**
     * Delete a single feed by its ID
     *
     * @param ?bool $hardDelete
     * @param ?bool $purgeUserActivities
     * @return StreamResponse<GeneratedModels\DeleteFeedResponse>
     * @throws StreamException
     */
    public function deleteFeed(
        ?bool $hardDelete = null, ?bool $purgeUserActivities = null): StreamResponse {
        return $this->feedsV3Client->deleteFeed($this->feedGroup, $this->feedId,$hardDelete, $purgeUserActivities);
    }
    /**
     * Create a single feed for a given feed group
     *
     * @param ?GeneratedModels\GetOrCreateFeedRequest $requestData
     * @param ?string $language
     * @param ?bool $translateText
     * @return StreamResponse<GeneratedModels\GetOrCreateFeedResponse>
     * @throws StreamException
     */
    public function getOrCreateFeed(
        ?GeneratedModels\GetOrCreateFeedRequest $requestData = null, ?string $language = null, ?bool $translateText = null): StreamResponse {
        return $this->feedsV3Client->getOrCreateFeed($this->feedGroup, $this->feedId, $requestData,$language, $translateText);
    }
    /**
     * Update an existing feed
     *
     * @param ?GeneratedModels\UpdateFeedRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateFeedResponse>
     * @throws StreamException
     */
    public function updateFeed(
        ?GeneratedModels\UpdateFeedRequest $requestData = null): StreamResponse {
        return $this->feedsV3Client->updateFeed($this->feedGroup, $this->feedId, $requestData);
    }
    /**
     * Mark activities as read/seen/watched. Can mark by timestamp (seen), activity IDs (read), or all as read.
     *
     * @param ?GeneratedModels\MarkActivityRequest $requestData
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function markActivity(
        ?GeneratedModels\MarkActivityRequest $requestData = null): StreamResponse {
        return $this->feedsV3Client->markActivity($this->feedGroup, $this->feedId, $requestData);
    }
    /**
     * Unpin an activity from a feed. This removes the pin, so the activity will no longer be displayed at the top of the feed.
     *
     * @param string $activityID
     * @param ?bool $enrichOwnFields
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\UnpinActivityResponse>
     * @throws StreamException
     */
    public function unpinActivity(
        string $activityID, ?bool $enrichOwnFields = null, ?string $userID = null): StreamResponse {
        return $this->feedsV3Client->unpinActivity($this->feedGroup, $this->feedId, $activityID,$enrichOwnFields, $userID);
    }
    /**
     * Pin an activity to a feed. Pinned activities are typically displayed at the top of a feed.
     *
     * @param string $activityID
     * @param ?GeneratedModels\PinActivityRequest $requestData
     * @return StreamResponse<GeneratedModels\PinActivityResponse>
     * @throws StreamException
     */
    public function pinActivity(
        string $activityID, ?GeneratedModels\PinActivityRequest $requestData = null): StreamResponse {
        return $this->feedsV3Client->pinActivity($this->feedGroup, $this->feedId, $activityID, $requestData);
    }
    /**
     * Query the current bans for one feed, newest first. Requires feed moderation permission. Active bans are returned by default.
     *
     * @param ?GeneratedModels\QueryFeedBansRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryFeedBansResponse>
     * @throws StreamException
     */
    public function queryFeedBans(
        ?GeneratedModels\QueryFeedBansRequest $requestData = null): StreamResponse {
        return $this->feedsV3Client->queryFeedBans($this->feedGroup, $this->feedId, $requestData);
    }
    /**
     * Changes the visibility of an existing feed. Follow reconciliation (rewriting pending follows on loosening, or removing disallowed follows/members on tightening) runs asynchronously in the background; the response returns optimistically with the intended visibility.
     *
     * @param GeneratedModels\ChangeFeedVisibilityRequest $requestData
     * @return StreamResponse<GeneratedModels\ChangeFeedVisibilityResponse>
     * @throws StreamException
     */
    public function changeFeedVisibility(
        GeneratedModels\ChangeFeedVisibilityRequest $requestData): StreamResponse {
        return $this->feedsV3Client->changeFeedVisibility($this->feedGroup, $this->feedId, $requestData);
    }
    /**
     * Returns the number of activities in a feed, the total number of comments on those activities (including nested replies), and the sum of both. With include_visible_activity_count it also returns visible_activity_count. The comment total is cached for a few seconds on large feeds.
     *
     * @param ?bool $includeVisibleActivityCount
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\GetFeedCountsResponse>
     * @throws StreamException
     */
    public function getFeedCounts(
        ?bool $includeVisibleActivityCount = null, ?string $userID = null): StreamResponse {
        return $this->feedsV3Client->getFeedCounts($this->feedGroup, $this->feedId,$includeVisibleActivityCount, $userID);
    }
    /**
     * Add, remove, or set members for a feed
     *
     * @param GeneratedModels\UpdateFeedMembersRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateFeedMembersResponse>
     * @throws StreamException
     */
    public function updateFeedMembers(
        GeneratedModels\UpdateFeedMembersRequest $requestData): StreamResponse {
        return $this->feedsV3Client->updateFeedMembers($this->feedGroup, $this->feedId, $requestData);
    }
    /**
     * Accepts a pending feed member request
     *
     * @param ?GeneratedModels\AcceptFeedMemberInviteRequest $requestData
     * @return StreamResponse<GeneratedModels\AcceptFeedMemberInviteResponse>
     * @throws StreamException
     */
    public function acceptFeedMemberInvite(
        ?GeneratedModels\AcceptFeedMemberInviteRequest $requestData = null): StreamResponse {
        return $this->feedsV3Client->acceptFeedMemberInvite($this->feedGroup, $this->feedId, $requestData);
    }
    /**
     * Query feed members based on filters with pagination and sorting options
     *
     * @param ?GeneratedModels\QueryFeedMembersRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryFeedMembersResponse>
     * @throws StreamException
     */
    public function queryFeedMembers(
        ?GeneratedModels\QueryFeedMembersRequest $requestData = null): StreamResponse {
        return $this->feedsV3Client->queryFeedMembers($this->feedGroup, $this->feedId, $requestData);
    }
    /**
     * Rejects a pending feed member request
     *
     * @param ?GeneratedModels\RejectFeedMemberInviteRequest $requestData
     * @return StreamResponse<GeneratedModels\RejectFeedMemberInviteResponse>
     * @throws StreamException
     */
    public function rejectFeedMemberInvite(
        ?GeneratedModels\RejectFeedMemberInviteRequest $requestData = null): StreamResponse {
        return $this->feedsV3Client->rejectFeedMemberInvite($this->feedGroup, $this->feedId, $requestData);
    }
    /**
     * Returns the unread and unseen counts of a notification feed, along with the last seen and last read timestamps, without building a page.
     *
     * @param ?string $view
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\GetNotificationStatusResponse>
     * @throws StreamException
     */
    public function getNotificationStatus(
        ?string $view = null, ?string $userID = null): StreamResponse {
        return $this->feedsV3Client->getNotificationStatus($this->feedGroup, $this->feedId,$view, $userID);
    }
    /**
     * Query pinned activities for a feed with filter query
     *
     * @param ?GeneratedModels\QueryPinnedActivitiesRequest $requestData
     * @param ?string $language
     * @param ?bool $translateText
     * @return StreamResponse<GeneratedModels\QueryPinnedActivitiesResponse>
     * @throws StreamException
     */
    public function queryPinnedActivities(
        ?GeneratedModels\QueryPinnedActivitiesRequest $requestData = null, ?string $language = null, ?bool $translateText = null): StreamResponse {
        return $this->feedsV3Client->queryPinnedActivities($this->feedGroup, $this->feedId, $requestData,$language, $translateText);
    }
}


// Helper templates for parameter signatures and calls in php

