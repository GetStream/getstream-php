<?php

namespace GetStream\Generated;

use GetStream\StreamResponse;
use GetStream\Exceptions\StreamException;
use GetStream\GeneratedModels;

/**
 * Generated API methods for Stream Client
 * 
 * This trait contains auto-generated methods from the OpenAPI specification.
 * Include this trait in your Client class to add these methods.
 */
trait FeedsTrait
{
    /**
     * Create a new activity or update an existing one
     *
     * @param GeneratedModels\AddActivityRequest $requestData
     * @return StreamResponse<GeneratedModels\AddActivityResponse>
     * @throws StreamException
     */
    public function addActivity(GeneratedModels\AddActivityRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/activities';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\AddActivityResponse::class);
    }
    /**
     * Create new activities or update existing ones in a batch operation
     *
     * @param GeneratedModels\UpsertActivitiesRequest $requestData
     * @return StreamResponse<GeneratedModels\UpsertActivitiesResponse>
     * @throws StreamException
     */
    public function upsertActivities(GeneratedModels\UpsertActivitiesRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/activities/batch';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UpsertActivitiesResponse::class);
    }
    /**
     * Updates certain fields of multiple activities in a batch. Use 'set' to update specific fields and 'unset' to remove fields. Activities that fail due to not found, permission denied, or no changes detected are silently skipped and not included in the response. However, validation errors (e.g., updating reserved fields, invalid field values, exceeding size limits) will fail the entire batch request.
     * Sends events:
     * - feeds.activity.updated
     *
     * @param GeneratedModels\UpdateActivitiesPartialBatchRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateActivitiesPartialBatchResponse>
     * @throws StreamException
     */
    public function updateActivitiesPartialBatch(GeneratedModels\UpdateActivitiesPartialBatchRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/activities/batch/partial';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateActivitiesPartialBatchResponse::class);
    }
    /**
     * Delete one or more activities by their IDs
     *
     * @param GeneratedModels\DeleteActivitiesRequest $requestData
     * @return StreamResponse<GeneratedModels\DeleteActivitiesResponse>
     * @throws StreamException
     */
    public function deleteActivities(GeneratedModels\DeleteActivitiesRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/activities/delete';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\DeleteActivitiesResponse::class);
    }
    /**
     * Track metric events (views, clicks, impressions) for activities. Supports batching up to 100 events per request. Each event is independently rate-limited per user per activity per metric. Server-side calls must include user_id.
     *
     * @param GeneratedModels\TrackActivityMetricsRequest $requestData
     * @return StreamResponse<GeneratedModels\TrackActivityMetricsResponse>
     * @throws StreamException
     */
    public function trackActivityMetrics(GeneratedModels\TrackActivityMetricsRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/activities/metrics/track';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\TrackActivityMetricsResponse::class);
    }
    /**
     * Query activities based on filters with pagination and sorting options
     *
     * @param ?GeneratedModels\QueryActivitiesRequest $requestData
     * @param ?string $language
     * @param ?bool $translateText
     * @return StreamResponse<GeneratedModels\QueryActivitiesResponse>
     * @throws StreamException
     */
    public function queryActivities(?GeneratedModels\QueryActivitiesRequest $requestData = null, ?string $language = null, ?bool $translateText = null): StreamResponse {
        $path = '/api/v2/feeds/activities/query';

        $queryParams = [];
        if ($language !== null) {
            $queryParams['language'] = $language;
        }
        if ($translateText !== null) {
            $queryParams['translate_text'] = $translateText;
        }
        $requestData ??= new GeneratedModels\QueryActivitiesRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryActivitiesResponse::class);
    }
    /**
     * Returns a single user's reactions across a set of activity IDs, without activity payloads
     *
     * @param GeneratedModels\BatchQueryActivityReactionsRequest $requestData
     * @return StreamResponse<GeneratedModels\BatchQueryActivityReactionsResponse>
     * @throws StreamException
     */
    public function batchQueryActivityReactions(GeneratedModels\BatchQueryActivityReactionsRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/activities/reactions/query';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\BatchQueryActivityReactionsResponse::class);
    }
    /**
     * Deletes a bookmark from an activity
     *
     * @param string $activityID
     * @param ?string $folderID
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\DeleteBookmarkResponse>
     * @throws StreamException
     */
    public function deleteBookmark(string $activityID, ?string $folderID = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{activity_id}/bookmarks';
        $path = str_replace('{activity_id}', (string) $activityID, $path);

        $queryParams = [];
        if ($folderID !== null) {
            $queryParams['folder_id'] = $folderID;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteBookmarkResponse::class);
    }
    /**
     * Updates a bookmark for an activity
     *
     * @param string $activityID
     * @param ?GeneratedModels\UpdateBookmarkRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateBookmarkResponse>
     * @throws StreamException
     */
    public function updateBookmark(string $activityID, ?GeneratedModels\UpdateBookmarkRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{activity_id}/bookmarks';
        $path = str_replace('{activity_id}', (string) $activityID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateBookmarkRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateBookmarkResponse::class);
    }
    /**
     * Adds a bookmark to an activity
     *
     * @param string $activityID
     * @param ?GeneratedModels\AddBookmarkRequest $requestData
     * @return StreamResponse<GeneratedModels\AddBookmarkResponse>
     * @throws StreamException
     */
    public function addBookmark(string $activityID, ?GeneratedModels\AddBookmarkRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{activity_id}/bookmarks';
        $path = str_replace('{activity_id}', (string) $activityID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\AddBookmarkRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\AddBookmarkResponse::class);
    }
    /**
     * Submit feedback for an activity including options to show less, hide, report, or mute the user
     *
     * @param string $activityID
     * @param ?GeneratedModels\ActivityFeedbackRequest $requestData
     * @return StreamResponse<GeneratedModels\ActivityFeedbackResponse>
     * @throws StreamException
     */
    public function activityFeedback(string $activityID, ?GeneratedModels\ActivityFeedbackRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{activity_id}/feedback';
        $path = str_replace('{activity_id}', (string) $activityID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\ActivityFeedbackRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ActivityFeedbackResponse::class);
    }
    /**
     * Cast a vote on a poll
     * Sends events:
     * - feeds.poll.vote_casted
     * - feeds.poll.vote_changed
     * - feeds.poll.vote_removed
     * - poll.vote_casted
     * - poll.vote_changed
     * - poll.vote_removed
     *
     * @param string $activityID
     * @param string $pollID
     * @param ?GeneratedModels\CastPollVoteRequest $requestData
     * @return StreamResponse<GeneratedModels\PollVoteResponse>
     * @throws StreamException
     */
    public function castPollVote(string $activityID, string $pollID, ?GeneratedModels\CastPollVoteRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{activity_id}/polls/{poll_id}/vote';
        $path = str_replace('{activity_id}', (string) $activityID, $path);
        $path = str_replace('{poll_id}', (string) $pollID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\CastPollVoteRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\PollVoteResponse::class);
    }
    /**
     * Delete a vote from a poll
     * Sends events:
     * - feeds.poll.vote_removed
     * - poll.vote_removed
     *
     * @param string $activityID
     * @param string $pollID
     * @param string $voteID
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\PollVoteResponse>
     * @throws StreamException
     */
    public function deletePollVote(string $activityID, string $pollID, string $voteID, ?string $userID = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{activity_id}/polls/{poll_id}/vote/{vote_id}';
        $path = str_replace('{activity_id}', (string) $activityID, $path);
        $path = str_replace('{poll_id}', (string) $pollID, $path);
        $path = str_replace('{vote_id}', (string) $voteID, $path);

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\PollVoteResponse::class);
    }
    /**
     * Adds a reaction to an activity
     *
     * @param string $activityID
     * @param GeneratedModels\AddReactionRequest $requestData
     * @return StreamResponse<GeneratedModels\AddReactionResponse>
     * @throws StreamException
     */
    public function addActivityReaction(string $activityID, GeneratedModels\AddReactionRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/activities/{activity_id}/reactions';
        $path = str_replace('{activity_id}', (string) $activityID, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\AddReactionResponse::class);
    }
    /**
     * Query activity reactions
     *
     * @param string $activityID
     * @param ?GeneratedModels\QueryActivityReactionsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryActivityReactionsResponse>
     * @throws StreamException
     */
    public function queryActivityReactions(string $activityID, ?GeneratedModels\QueryActivityReactionsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{activity_id}/reactions/query';
        $path = str_replace('{activity_id}', (string) $activityID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryActivityReactionsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryActivityReactionsResponse::class);
    }
    /**
     * Removes a reaction from an activity
     *
     * @param string $activityID
     * @param string $type
     * @param ?bool $deleteNotificationActivity
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\DeleteActivityReactionResponse>
     * @throws StreamException
     */
    public function deleteActivityReaction(string $activityID, string $type, ?bool $deleteNotificationActivity = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{activity_id}/reactions/{type}';
        $path = str_replace('{activity_id}', (string) $activityID, $path);
        $path = str_replace('{type}', (string) $type, $path);

        $queryParams = [];
        if ($deleteNotificationActivity !== null) {
            $queryParams['delete_notification_activity'] = $deleteNotificationActivity;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteActivityReactionResponse::class);
    }
    /**
     * List the shares recorded for an activity, newest-first
     *
     * @param string $activityID
     * @param ?int $limit
     * @param ?string $prev
     * @param ?string $next
     * @return StreamResponse<GeneratedModels\QueryActivitySharesResponse>
     * @throws StreamException
     */
    public function queryActivityShares(string $activityID, ?int $limit = null, ?string $prev = null, ?string $next = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{activity_id}/shares';
        $path = str_replace('{activity_id}', (string) $activityID, $path);

        $queryParams = [];
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        if ($prev !== null) {
            $queryParams['prev'] = $prev;
        }
        if ($next !== null) {
            $queryParams['next'] = $next;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\QueryActivitySharesResponse::class);
    }
    /**
     * Delete a single activity by its ID
     *
     * @param string $id
     * @param ?bool $hardDelete
     * @param ?bool $deleteNotificationActivity
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\DeleteActivityResponse>
     * @throws StreamException
     */
    public function deleteActivity(string $id, ?bool $hardDelete = null, ?bool $deleteNotificationActivity = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($hardDelete !== null) {
            $queryParams['hard_delete'] = $hardDelete;
        }
        if ($deleteNotificationActivity !== null) {
            $queryParams['delete_notification_activity'] = $deleteNotificationActivity;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteActivityResponse::class);
    }
    /**
     * Returns activity by ID
     *
     * @param string $id
     * @param ?string $commentSort
     * @param ?int $commentLimit
     * @param ?bool $skipOwnFollowings
     * @param ?string $userID
     * @param ?string $language
     * @param ?bool $translateText
     * @param ?bool $includeTopLevelCommentCount
     * @param ?bool $includeSoftDeletedActivities
     * @param ?bool $includeModeratedActivities
     * @param ?bool $skipViewerVisibility
     * @return StreamResponse<GeneratedModels\GetActivityResponse>
     * @throws StreamException
     */
    public function getActivity(string $id, ?string $commentSort = null, ?int $commentLimit = null, ?bool $skipOwnFollowings = null, ?string $userID = null, ?string $language = null, ?bool $translateText = null, ?bool $includeTopLevelCommentCount = null, ?bool $includeSoftDeletedActivities = null, ?bool $includeModeratedActivities = null, ?bool $skipViewerVisibility = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($commentSort !== null) {
            $queryParams['comment_sort'] = $commentSort;
        }
        if ($commentLimit !== null) {
            $queryParams['comment_limit'] = $commentLimit;
        }
        if ($skipOwnFollowings !== null) {
            $queryParams['skip_own_followings'] = $skipOwnFollowings;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        if ($language !== null) {
            $queryParams['language'] = $language;
        }
        if ($translateText !== null) {
            $queryParams['translate_text'] = $translateText;
        }
        if ($includeTopLevelCommentCount !== null) {
            $queryParams['include_top_level_comment_count'] = $includeTopLevelCommentCount;
        }
        if ($includeSoftDeletedActivities !== null) {
            $queryParams['include_soft_deleted_activities'] = $includeSoftDeletedActivities;
        }
        if ($includeModeratedActivities !== null) {
            $queryParams['include_moderated_activities'] = $includeModeratedActivities;
        }
        if ($skipViewerVisibility !== null) {
            $queryParams['skip_viewer_visibility'] = $skipViewerVisibility;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetActivityResponse::class);
    }
    /**
     * Updates certain fields of the activity. Use 'set' to update specific fields and 'unset' to remove fields. This allows you to update only the fields you need without replacing the entire activity. Useful for updating reply restrictions ('restrict_replies'), mentioned users, or custom data. Changing `feeds` is a placement change (add/delete on those feeds), not an activity content update.
     * Sends events:
     * - feeds.activity.updated
     *
     * @param string $id
     * @param ?GeneratedModels\UpdateActivityPartialRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateActivityPartialResponse>
     * @throws StreamException
     */
    public function updateActivityPartial(string $id, ?GeneratedModels\UpdateActivityPartialRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateActivityPartialRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateActivityPartialResponse::class);
    }
    /**
     * Replaces an activity with the provided data. Use this to update text, attachments, reply restrictions ('restrict_replies'), mentioned users, and other activity fields. Note: This is a full update - any fields not provided will be cleared. Changing `feeds` is a placement change (add/delete on those feeds), not an activity content update.
     * Sends events:
     * - feeds.activity.updated
     *
     * @param string $id
     * @param ?GeneratedModels\UpdateActivityRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateActivityResponse>
     * @throws StreamException
     */
    public function updateActivity(string $id, ?GeneratedModels\UpdateActivityRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateActivityRequest();
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdateActivityResponse::class);
    }
    /**
     * Restores a soft-deleted, moderation-removed, or shadow-blocked activity by its ID. Client-side, a soft-deleted activity can be restored only by the user who deleted it (for a server-side delete, the user_id it was made for); activities deleted before deleters were recorded can be restored by their author. Moderation-blocked activities can only be restored server-side.
     *
     * @param string $id
     * @param ?GeneratedModels\RestoreActivityRequest $requestData
     * @param ?bool $enrichOwnFields
     * @return StreamResponse<GeneratedModels\RestoreActivityResponse>
     * @throws StreamException
     */
    public function restoreActivity(string $id, ?GeneratedModels\RestoreActivityRequest $requestData = null, ?bool $enrichOwnFields = null): StreamResponse {
        $path = '/api/v2/feeds/activities/{id}/restore';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($enrichOwnFields !== null) {
            $queryParams['enrich_own_fields'] = $enrichOwnFields;
        }
        $requestData ??= new GeneratedModels\RestoreActivityRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\RestoreActivityResponse::class);
    }
    /**
     * Translates an activity's text to a given language using automated translation
     * Sends events:
     * - feeds.activity.updated
     *
     * @param string $id
     * @param GeneratedModels\TranslateActivityRequest $requestData
     * @return StreamResponse<GeneratedModels\TranslateActivityResponse>
     * @throws StreamException
     */
    public function translateActivity(string $id, GeneratedModels\TranslateActivityRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/activities/{id}/translate';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\TranslateActivityResponse::class);
    }
    /**
     * Query bookmark folders with filter query
     *
     * @param ?GeneratedModels\QueryBookmarkFoldersRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryBookmarkFoldersResponse>
     * @throws StreamException
     */
    public function queryBookmarkFolders(?GeneratedModels\QueryBookmarkFoldersRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/bookmark_folders/query';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryBookmarkFoldersRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryBookmarkFoldersResponse::class);
    }
    /**
     * Delete a bookmark folder by its ID
     *
     * @param string $folderID
     * @return StreamResponse<GeneratedModels\DeleteBookmarkFolderResponse>
     * @throws StreamException
     */
    public function deleteBookmarkFolder(string $folderID): StreamResponse {
        $path = '/api/v2/feeds/bookmark_folders/{folder_id}';
        $path = str_replace('{folder_id}', (string) $folderID, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteBookmarkFolderResponse::class);
    }
    /**
     * Update a bookmark folder by its ID
     *
     * @param string $folderID
     * @param ?GeneratedModels\UpdateBookmarkFolderRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateBookmarkFolderResponse>
     * @throws StreamException
     */
    public function updateBookmarkFolder(string $folderID, ?GeneratedModels\UpdateBookmarkFolderRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/bookmark_folders/{folder_id}';
        $path = str_replace('{folder_id}', (string) $folderID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateBookmarkFolderRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateBookmarkFolderResponse::class);
    }
    /**
     * Query bookmarks with filter query
     *
     * @param ?GeneratedModels\QueryBookmarksRequest $requestData
     * @param ?string $language
     * @param ?bool $translateText
     * @return StreamResponse<GeneratedModels\QueryBookmarksResponse>
     * @throws StreamException
     */
    public function queryBookmarks(?GeneratedModels\QueryBookmarksRequest $requestData = null, ?string $language = null, ?bool $translateText = null): StreamResponse {
        $path = '/api/v2/feeds/bookmarks/query';

        $queryParams = [];
        if ($language !== null) {
            $queryParams['language'] = $language;
        }
        if ($translateText !== null) {
            $queryParams['translate_text'] = $translateText;
        }
        $requestData ??= new GeneratedModels\QueryBookmarksRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryBookmarksResponse::class);
    }
    /**
     * Delete collections in a batch operation. Users can only delete their own collections.
     *
     * @param array $collectionRefs
     * @param ?bool $hardDelete
     * @return StreamResponse<GeneratedModels\DeleteCollectionsResponse>
     * @throws StreamException
     */
    public function deleteCollections(array $collectionRefs, ?bool $hardDelete = null): StreamResponse {
        $path = '/api/v2/feeds/collections';

        $queryParams = [];
        if ($collectionRefs !== null) {
            $queryParams['collection_refs'] = $collectionRefs;
        }
        if ($hardDelete !== null) {
            $queryParams['hard_delete'] = $hardDelete;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteCollectionsResponse::class);
    }
    /**
     * Read collections by their references. By default, users can only read their own collections.
     *
     * @param ?string $userID
     * @param ?array $collectionRefs
     * @return StreamResponse<GeneratedModels\ReadCollectionsResponse>
     * @throws StreamException
     */
    public function readCollections(?string $userID = null, ?array $collectionRefs = null): StreamResponse {
        $path = '/api/v2/feeds/collections';

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        if ($collectionRefs !== null) {
            $queryParams['collection_refs'] = $collectionRefs;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ReadCollectionsResponse::class);
    }
    /**
     * Update existing collections in a batch operation. Only the custom data field is updatable. Users can only update their own collections.
     *
     * @param GeneratedModels\UpdateCollectionsRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateCollectionsResponse>
     * @throws StreamException
     */
    public function updateCollections(GeneratedModels\UpdateCollectionsRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/collections';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateCollectionsResponse::class);
    }
    /**
     * Create new collections in a batch operation. Collections are data objects that can be attached to activities for managing shared data across multiple activities.
     *
     * @param GeneratedModels\CreateCollectionsRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateCollectionsResponse>
     * @throws StreamException
     */
    public function createCollections(GeneratedModels\CreateCollectionsRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/collections';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateCollectionsResponse::class);
    }
    /**
     * Insert new collections or update existing ones in a batch operation. A deleted collection is created again from the request. Only the custom data field is updatable for existing collections.
     *
     * @param GeneratedModels\UpsertCollectionsRequest $requestData
     * @return StreamResponse<GeneratedModels\UpsertCollectionsResponse>
     * @throws StreamException
     */
    public function upsertCollections(GeneratedModels\UpsertCollectionsRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/collections';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpsertCollectionsResponse::class);
    }
    /**
     * Query collections with filter query
     *
     * @param ?GeneratedModels\QueryCollectionsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryCollectionsResponse>
     * @throws StreamException
     */
    public function queryCollections(?GeneratedModels\QueryCollectionsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/collections/query';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryCollectionsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryCollectionsResponse::class);
    }
    /**
     * Retrieve a threaded list of comments for a specific object (e.g., activity), with configurable depth, sorting, and pagination
     *
     * @param string $objectID
     * @param string $objectType
     * @param ?int $depth
     * @param ?string $sort
     * @param ?int $repliesLimit
     * @param ?string $idAround
     * @param ?string $language
     * @param ?bool $translateText
     * @param ?string $userID
     * @param ?int $limit
     * @param ?string $prev
     * @param ?string $next
     * @param ?bool $includeTopLevelCommentCount
     * @return StreamResponse<GeneratedModels\GetCommentsResponse>
     * @throws StreamException
     */
    public function getComments(string $objectID, string $objectType, ?int $depth = null, ?string $sort = null, ?int $repliesLimit = null, ?string $idAround = null, ?string $language = null, ?bool $translateText = null, ?string $userID = null, ?int $limit = null, ?string $prev = null, ?string $next = null, ?bool $includeTopLevelCommentCount = null): StreamResponse {
        $path = '/api/v2/feeds/comments';

        $queryParams = [];
        if ($objectID !== null) {
            $queryParams['object_id'] = $objectID;
        }
        if ($objectType !== null) {
            $queryParams['object_type'] = $objectType;
        }
        if ($depth !== null) {
            $queryParams['depth'] = $depth;
        }
        if ($sort !== null) {
            $queryParams['sort'] = $sort;
        }
        if ($repliesLimit !== null) {
            $queryParams['replies_limit'] = $repliesLimit;
        }
        if ($idAround !== null) {
            $queryParams['id_around'] = $idAround;
        }
        if ($language !== null) {
            $queryParams['language'] = $language;
        }
        if ($translateText !== null) {
            $queryParams['translate_text'] = $translateText;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        if ($prev !== null) {
            $queryParams['prev'] = $prev;
        }
        if ($next !== null) {
            $queryParams['next'] = $next;
        }
        if ($includeTopLevelCommentCount !== null) {
            $queryParams['include_top_level_comment_count'] = $includeTopLevelCommentCount;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetCommentsResponse::class);
    }
    /**
     * Adds a comment to an object (e.g., activity) or a reply to an existing comment, and broadcasts appropriate events
     *
     * @param ?GeneratedModels\AddCommentRequest $requestData
     * @return StreamResponse<GeneratedModels\AddCommentResponse>
     * @throws StreamException
     */
    public function addComment(?GeneratedModels\AddCommentRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/comments';

        $queryParams = [];
        $requestData ??= new GeneratedModels\AddCommentRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\AddCommentResponse::class);
    }
    /**
     * Adds multiple comments in a single request. Each comment must specify the object type and ID.
     *
     * @param GeneratedModels\AddCommentsBatchRequest $requestData
     * @return StreamResponse<GeneratedModels\AddCommentsBatchResponse>
     * @throws StreamException
     */
    public function addCommentsBatch(GeneratedModels\AddCommentsBatchRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/comments/batch';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\AddCommentsBatchResponse::class);
    }
    /**
     * Query comments using MongoDB-style filters with pagination and sorting options
     *
     * @param GeneratedModels\QueryCommentsRequest $requestData
     * @param ?string $language
     * @param ?bool $translateText
     * @return StreamResponse<GeneratedModels\QueryCommentsResponse>
     * @throws StreamException
     */
    public function queryComments(GeneratedModels\QueryCommentsRequest $requestData, ?string $language = null, ?bool $translateText = null): StreamResponse {
        $path = '/api/v2/feeds/comments/query';

        $queryParams = [];
        if ($language !== null) {
            $queryParams['language'] = $language;
        }
        if ($translateText !== null) {
            $queryParams['translate_text'] = $translateText;
        }
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryCommentsResponse::class);
    }
    /**
     * Returns a single user's reactions across a set of comment IDs, without comment payloads
     *
     * @param GeneratedModels\BatchQueryCommentReactionsRequest $requestData
     * @return StreamResponse<GeneratedModels\BatchQueryCommentReactionsResponse>
     * @throws StreamException
     */
    public function batchQueryCommentReactions(GeneratedModels\BatchQueryCommentReactionsRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/comments/reactions/query';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\BatchQueryCommentReactionsResponse::class);
    }
    /**
     * Deletes a bookmark from a comment
     *
     * @param string $commentID
     * @param ?string $folderID
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\DeleteCommentBookmarkResponse>
     * @throws StreamException
     */
    public function deleteCommentBookmark(string $commentID, ?string $folderID = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/feeds/comments/{comment_id}/bookmarks';
        $path = str_replace('{comment_id}', (string) $commentID, $path);

        $queryParams = [];
        if ($folderID !== null) {
            $queryParams['folder_id'] = $folderID;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteCommentBookmarkResponse::class);
    }
    /**
     * Updates a bookmark for a comment
     *
     * @param string $commentID
     * @param ?GeneratedModels\UpdateCommentBookmarkRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateCommentBookmarkResponse>
     * @throws StreamException
     */
    public function updateCommentBookmark(string $commentID, ?GeneratedModels\UpdateCommentBookmarkRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/comments/{comment_id}/bookmarks';
        $path = str_replace('{comment_id}', (string) $commentID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateCommentBookmarkRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateCommentBookmarkResponse::class);
    }
    /**
     * Adds a bookmark to a comment
     *
     * @param string $commentID
     * @param ?GeneratedModels\AddCommentBookmarkRequest $requestData
     * @return StreamResponse<GeneratedModels\AddCommentBookmarkResponse>
     * @throws StreamException
     */
    public function addCommentBookmark(string $commentID, ?GeneratedModels\AddCommentBookmarkRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/comments/{comment_id}/bookmarks';
        $path = str_replace('{comment_id}', (string) $commentID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\AddCommentBookmarkRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\AddCommentBookmarkResponse::class);
    }
    /**
     * Deletes a comment from an object (e.g., activity) and broadcasts appropriate events
     *
     * @param string $id
     * @param ?bool $hardDelete
     * @param ?bool $deleteNotificationActivity
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\DeleteCommentResponse>
     * @throws StreamException
     */
    public function deleteComment(string $id, ?bool $hardDelete = null, ?bool $deleteNotificationActivity = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/feeds/comments/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($hardDelete !== null) {
            $queryParams['hard_delete'] = $hardDelete;
        }
        if ($deleteNotificationActivity !== null) {
            $queryParams['delete_notification_activity'] = $deleteNotificationActivity;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteCommentResponse::class);
    }
    /**
     * Get a comment by ID
     *
     * @param string $id
     * @param ?string $userID
     * @param ?string $language
     * @param ?bool $translateText
     * @return StreamResponse<GeneratedModels\GetCommentResponse>
     * @throws StreamException
     */
    public function getComment(string $id, ?string $userID = null, ?string $language = null, ?bool $translateText = null): StreamResponse {
        $path = '/api/v2/feeds/comments/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        if ($language !== null) {
            $queryParams['language'] = $language;
        }
        if ($translateText !== null) {
            $queryParams['translate_text'] = $translateText;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetCommentResponse::class);
    }
    /**
     * Updates a comment on an object (e.g., activity) and broadcasts appropriate events
     *
     * @param string $id
     * @param ?GeneratedModels\UpdateCommentRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateCommentResponse>
     * @throws StreamException
     */
    public function updateComment(string $id, ?GeneratedModels\UpdateCommentRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/comments/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateCommentRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateCommentResponse::class);
    }
    /**
     * Hide or unhide a comment for the current user
     *
     * @param string $id
     * @param ?GeneratedModels\CommentFeedbackRequest $requestData
     * @return StreamResponse<GeneratedModels\CommentFeedbackResponse>
     * @throws StreamException
     */
    public function commentFeedback(string $id, ?GeneratedModels\CommentFeedbackRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/comments/{id}/feedback';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\CommentFeedbackRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CommentFeedbackResponse::class);
    }
    /**
     * Updates certain fields of the comment. Use 'set' to update specific fields and 'unset' to remove fields.
     * Sends events:
     * - feeds.activity.updated
     * - feeds.comment.updated
     *
     * @param string $id
     * @param ?GeneratedModels\UpdateCommentPartialRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateCommentPartialResponse>
     * @throws StreamException
     */
    public function updateCommentPartial(string $id, ?GeneratedModels\UpdateCommentPartialRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/comments/{id}/partial';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateCommentPartialRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UpdateCommentPartialResponse::class);
    }
    /**
     * Adds a reaction to a comment
     *
     * @param string $id
     * @param GeneratedModels\AddCommentReactionRequest $requestData
     * @return StreamResponse<GeneratedModels\AddCommentReactionResponse>
     * @throws StreamException
     */
    public function addCommentReaction(string $id, GeneratedModels\AddCommentReactionRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/comments/{id}/reactions';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\AddCommentReactionResponse::class);
    }
    /**
     * Query comment reactions
     *
     * @param string $id
     * @param ?GeneratedModels\QueryCommentReactionsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryCommentReactionsResponse>
     * @throws StreamException
     */
    public function queryCommentReactions(string $id, ?GeneratedModels\QueryCommentReactionsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/comments/{id}/reactions/query';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryCommentReactionsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryCommentReactionsResponse::class);
    }
    /**
     * Deletes a reaction from a comment
     *
     * @param string $id
     * @param string $type
     * @param ?bool $deleteNotificationActivity
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\DeleteCommentReactionResponse>
     * @throws StreamException
     */
    public function deleteCommentReaction(string $id, string $type, ?bool $deleteNotificationActivity = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/feeds/comments/{id}/reactions/{type}';
        $path = str_replace('{id}', (string) $id, $path);
        $path = str_replace('{type}', (string) $type, $path);

        $queryParams = [];
        if ($deleteNotificationActivity !== null) {
            $queryParams['delete_notification_activity'] = $deleteNotificationActivity;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteCommentReactionResponse::class);
    }
    /**
     * Retrieve a threaded list of replies for a single comment, with configurable depth, sorting, and pagination
     *
     * @param string $id
     * @param ?int $depth
     * @param ?string $sort
     * @param ?int $repliesLimit
     * @param ?string $idAround
     * @param ?string $language
     * @param ?bool $translateText
     * @param ?string $userID
     * @param ?int $limit
     * @param ?string $prev
     * @param ?string $next
     * @return StreamResponse<GeneratedModels\GetCommentRepliesResponse>
     * @throws StreamException
     */
    public function getCommentReplies(string $id, ?int $depth = null, ?string $sort = null, ?int $repliesLimit = null, ?string $idAround = null, ?string $language = null, ?bool $translateText = null, ?string $userID = null, ?int $limit = null, ?string $prev = null, ?string $next = null): StreamResponse {
        $path = '/api/v2/feeds/comments/{id}/replies';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($depth !== null) {
            $queryParams['depth'] = $depth;
        }
        if ($sort !== null) {
            $queryParams['sort'] = $sort;
        }
        if ($repliesLimit !== null) {
            $queryParams['replies_limit'] = $repliesLimit;
        }
        if ($idAround !== null) {
            $queryParams['id_around'] = $idAround;
        }
        if ($language !== null) {
            $queryParams['language'] = $language;
        }
        if ($translateText !== null) {
            $queryParams['translate_text'] = $translateText;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        if ($prev !== null) {
            $queryParams['prev'] = $prev;
        }
        if ($next !== null) {
            $queryParams['next'] = $next;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetCommentRepliesResponse::class);
    }
    /**
     * Restores a soft-deleted, moderation-removed, or shadow-blocked comment by its ID. Client-side, a soft-deleted comment can be restored only by the user who deleted it (for a server-side delete, the user_id it was made for); comments deleted before deleters were recorded can be restored by their author. A client-side restore undeletes the comment and the descendants removed by the same delete, without undoing moderation on replies. Moderation-blocked comments can only be restored server-side, which also clears moderation on descendants.
     *
     * @param string $id
     * @param ?GeneratedModels\RestoreCommentRequest $requestData
     * @return StreamResponse<GeneratedModels\RestoreCommentResponse>
     * @throws StreamException
     */
    public function restoreComment(string $id, ?GeneratedModels\RestoreCommentRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/comments/{id}/restore';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\RestoreCommentRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\RestoreCommentResponse::class);
    }
    /**
     * Translates a comment's text to a given language using automated translation
     * Sends events:
     * - feeds.comment.updated
     *
     * @param string $id
     * @param GeneratedModels\TranslateCommentRequest $requestData
     * @return StreamResponse<GeneratedModels\TranslateCommentResponse>
     * @throws StreamException
     */
    public function translateComment(string $id, GeneratedModels\TranslateCommentRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/comments/{id}/translate';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\TranslateCommentResponse::class);
    }
    /**
     * Starts an async task that exports all feeds data of the app in export format v1. Poll the task for the result
     *
     * @param ?GeneratedModels\ExportFeedsAppRequest $requestData
     * @return StreamResponse<GeneratedModels\ExportFeedsResponse>
     * @throws StreamException
     */
    public function exportFeedsApp(?GeneratedModels\ExportFeedsAppRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/export/app';

        $queryParams = [];
        $requestData ??= new GeneratedModels\ExportFeedsAppRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ExportFeedsResponse::class);
    }
    /**
     * Cancels a queued or processing feeds export. A queued export is cancelled immediately; a processing one is stopped by the worker, which removes the files it wrote
     *
     * @param string $taskID
     * @return StreamResponse<GeneratedModels\CancelExportFeedsResponse>
     * @throws StreamException
     */
    public function cancelExportFeeds(string $taskID): StreamResponse {
        $path = '/api/v2/feeds/export/{task_id}/cancel';
        $path = str_replace('{task_id}', (string) $taskID, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CancelExportFeedsResponse::class);
    }
    /**
     * Starts an async task that exports activities, comments, reactions or follows in export format v1, optionally filtered by user and creation time. Poll the task for the result
     *
     * @param string $type
     * @param ?GeneratedModels\ExportFeedsByTypeRequest $requestData
     * @return StreamResponse<GeneratedModels\ExportFeedsResponse>
     * @throws StreamException
     */
    public function exportFeedsByType(string $type, ?GeneratedModels\ExportFeedsByTypeRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/export/{type}';
        $path = str_replace('{type}', (string) $type, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\ExportFeedsByTypeRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ExportFeedsResponse::class);
    }
    /**
     * List all feed groups for the application
     *
     * @param ?bool $includeSoftDeleted
     * @return StreamResponse<GeneratedModels\ListFeedGroupsResponse>
     * @throws StreamException
     */
    public function listFeedGroups(?bool $includeSoftDeleted = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups';

        $queryParams = [];
        if ($includeSoftDeleted !== null) {
            $queryParams['include_soft_deleted'] = $includeSoftDeleted;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListFeedGroupsResponse::class);
    }
    /**
     * Creates a new feed group with the specified configuration
     *
     * @param GeneratedModels\CreateFeedGroupRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateFeedGroupResponse>
     * @throws StreamException
     */
    public function createFeedGroup(GeneratedModels\CreateFeedGroupRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/feed_groups';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateFeedGroupResponse::class);
    }
    /**
     * Delete a single feed by its ID
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param ?bool $hardDelete
     * @param ?bool $purgeUserActivities
     * @return StreamResponse<GeneratedModels\DeleteFeedResponse>
     * @throws StreamException
     */
    public function deleteFeed(string $feedGroupID, string $feedID, ?bool $hardDelete = null, ?bool $purgeUserActivities = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);

        $queryParams = [];
        if ($hardDelete !== null) {
            $queryParams['hard_delete'] = $hardDelete;
        }
        if ($purgeUserActivities !== null) {
            $queryParams['purge_user_activities'] = $purgeUserActivities;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteFeedResponse::class);
    }
    /**
     * Create a single feed for a given feed group
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param ?GeneratedModels\GetOrCreateFeedRequest $requestData
     * @param ?string $language
     * @param ?bool $translateText
     * @return StreamResponse<GeneratedModels\GetOrCreateFeedResponse>
     * @throws StreamException
     */
    public function getOrCreateFeed(string $feedGroupID, string $feedID, ?GeneratedModels\GetOrCreateFeedRequest $requestData = null, ?string $language = null, ?bool $translateText = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);

        $queryParams = [];
        if ($language !== null) {
            $queryParams['language'] = $language;
        }
        if ($translateText !== null) {
            $queryParams['translate_text'] = $translateText;
        }
        $requestData ??= new GeneratedModels\GetOrCreateFeedRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\GetOrCreateFeedResponse::class);
    }
    /**
     * Update an existing feed
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param ?GeneratedModels\UpdateFeedRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateFeedResponse>
     * @throws StreamException
     */
    public function updateFeed(string $feedGroupID, string $feedID, ?GeneratedModels\UpdateFeedRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateFeedRequest();
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdateFeedResponse::class);
    }
    /**
     * Mark activities as read/seen/watched. Can mark by timestamp (seen), activity IDs (read), or all as read.
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param ?GeneratedModels\MarkActivityRequest $requestData
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function markActivity(string $feedGroupID, string $feedID, ?GeneratedModels\MarkActivityRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}/activities/mark/batch';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\MarkActivityRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Unpin an activity from a feed. This removes the pin, so the activity will no longer be displayed at the top of the feed.
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param string $activityID
     * @param ?bool $enrichOwnFields
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\UnpinActivityResponse>
     * @throws StreamException
     */
    public function unpinActivity(string $feedGroupID, string $feedID, string $activityID, ?bool $enrichOwnFields = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}/activities/{activity_id}/pin';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);
        $path = str_replace('{activity_id}', (string) $activityID, $path);

        $queryParams = [];
        if ($enrichOwnFields !== null) {
            $queryParams['enrich_own_fields'] = $enrichOwnFields;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\UnpinActivityResponse::class);
    }
    /**
     * Pin an activity to a feed. Pinned activities are typically displayed at the top of a feed.
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param string $activityID
     * @param ?GeneratedModels\PinActivityRequest $requestData
     * @return StreamResponse<GeneratedModels\PinActivityResponse>
     * @throws StreamException
     */
    public function pinActivity(string $feedGroupID, string $feedID, string $activityID, ?GeneratedModels\PinActivityRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}/activities/{activity_id}/pin';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);
        $path = str_replace('{activity_id}', (string) $activityID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\PinActivityRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\PinActivityResponse::class);
    }
    /**
     * Query the current bans for one feed, newest first. Requires feed moderation permission. Active bans are returned by default.
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param ?GeneratedModels\QueryFeedBansRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryFeedBansResponse>
     * @throws StreamException
     */
    public function queryFeedBans(string $feedGroupID, string $feedID, ?GeneratedModels\QueryFeedBansRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}/bans/query';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryFeedBansRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryFeedBansResponse::class);
    }
    /**
     * Changes the visibility of an existing feed. Follow reconciliation (rewriting pending follows on loosening, or removing disallowed follows/members on tightening) runs asynchronously in the background; the response returns optimistically with the intended visibility.
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param GeneratedModels\ChangeFeedVisibilityRequest $requestData
     * @return StreamResponse<GeneratedModels\ChangeFeedVisibilityResponse>
     * @throws StreamException
     */
    public function changeFeedVisibility(string $feedGroupID, string $feedID, GeneratedModels\ChangeFeedVisibilityRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}/change_visibility';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ChangeFeedVisibilityResponse::class);
    }
    /**
     * Returns the number of activities in a feed, the total number of comments on those activities (including nested replies), and the sum of both. With include_visible_activity_count it also returns visible_activity_count. The comment total is cached for a few seconds on large feeds.
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param ?bool $includeVisibleActivityCount
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\GetFeedCountsResponse>
     * @throws StreamException
     */
    public function getFeedCounts(string $feedGroupID, string $feedID, ?bool $includeVisibleActivityCount = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}/counts';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);

        $queryParams = [];
        if ($includeVisibleActivityCount !== null) {
            $queryParams['include_visible_activity_count'] = $includeVisibleActivityCount;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetFeedCountsResponse::class);
    }
    /**
     * Add, remove, or set members for a feed
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param GeneratedModels\UpdateFeedMembersRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateFeedMembersResponse>
     * @throws StreamException
     */
    public function updateFeedMembers(string $feedGroupID, string $feedID, GeneratedModels\UpdateFeedMembersRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}/members';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateFeedMembersResponse::class);
    }
    /**
     * Accepts a pending feed member request
     *
     * @param string $feedID
     * @param string $feedGroupID
     * @param ?GeneratedModels\AcceptFeedMemberInviteRequest $requestData
     * @return StreamResponse<GeneratedModels\AcceptFeedMemberInviteResponse>
     * @throws StreamException
     */
    public function acceptFeedMemberInvite(string $feedID, string $feedGroupID, ?GeneratedModels\AcceptFeedMemberInviteRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}/members/accept';
        $path = str_replace('{feed_id}', (string) $feedID, $path);
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\AcceptFeedMemberInviteRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\AcceptFeedMemberInviteResponse::class);
    }
    /**
     * Query feed members based on filters with pagination and sorting options
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param ?GeneratedModels\QueryFeedMembersRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryFeedMembersResponse>
     * @throws StreamException
     */
    public function queryFeedMembers(string $feedGroupID, string $feedID, ?GeneratedModels\QueryFeedMembersRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}/members/query';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryFeedMembersRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryFeedMembersResponse::class);
    }
    /**
     * Rejects a pending feed member request
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param ?GeneratedModels\RejectFeedMemberInviteRequest $requestData
     * @return StreamResponse<GeneratedModels\RejectFeedMemberInviteResponse>
     * @throws StreamException
     */
    public function rejectFeedMemberInvite(string $feedGroupID, string $feedID, ?GeneratedModels\RejectFeedMemberInviteRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}/members/reject';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\RejectFeedMemberInviteRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\RejectFeedMemberInviteResponse::class);
    }
    /**
     * Returns the unread and unseen counts of a notification feed, along with the last seen and last read timestamps, without building a page.
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param ?string $view
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\GetNotificationStatusResponse>
     * @throws StreamException
     */
    public function getNotificationStatus(string $feedGroupID, string $feedID, ?string $view = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}/notification_status';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);

        $queryParams = [];
        if ($view !== null) {
            $queryParams['view'] = $view;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetNotificationStatusResponse::class);
    }
    /**
     * Query pinned activities for a feed with filter query
     *
     * @param string $feedGroupID
     * @param string $feedID
     * @param ?GeneratedModels\QueryPinnedActivitiesRequest $requestData
     * @param ?string $language
     * @param ?bool $translateText
     * @return StreamResponse<GeneratedModels\QueryPinnedActivitiesResponse>
     * @throws StreamException
     */
    public function queryPinnedActivities(string $feedGroupID, string $feedID, ?GeneratedModels\QueryPinnedActivitiesRequest $requestData = null, ?string $language = null, ?bool $translateText = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/feeds/{feed_id}/pinned_activities/query';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);
        $path = str_replace('{feed_id}', (string) $feedID, $path);

        $queryParams = [];
        if ($language !== null) {
            $queryParams['language'] = $language;
        }
        if ($translateText !== null) {
            $queryParams['translate_text'] = $translateText;
        }
        $requestData ??= new GeneratedModels\QueryPinnedActivitiesRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryPinnedActivitiesResponse::class);
    }
    /**
     * Get follow suggestions for a feed group
     *
     * @param string $feedGroupID
     * @param ?int $limit
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\GetFollowSuggestionsResponse>
     * @throws StreamException
     */
    public function getFollowSuggestions(string $feedGroupID, ?int $limit = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/follow_suggestions';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);

        $queryParams = [];
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetFollowSuggestionsResponse::class);
    }
    /**
     * Restores a soft-deleted feed group by its ID. Only clears DeletedAt in the database; no other fields are updated.
     *
     * @param string $feedGroupID
     * @return StreamResponse<GeneratedModels\RestoreFeedGroupResponse>
     * @throws StreamException
     */
    public function restoreFeedGroup(string $feedGroupID): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{feed_group_id}/restore';
        $path = str_replace('{feed_group_id}', (string) $feedGroupID, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\RestoreFeedGroupResponse::class);
    }
    /**
     * Delete a feed group by its ID. Can perform a soft delete (default) or hard delete.
     *
     * @param string $id
     * @param ?bool $hardDelete
     * @return StreamResponse<GeneratedModels\DeleteFeedGroupResponse>
     * @throws StreamException
     */
    public function deleteFeedGroup(string $id, ?bool $hardDelete = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($hardDelete !== null) {
            $queryParams['hard_delete'] = $hardDelete;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteFeedGroupResponse::class);
    }
    /**
     * Get a feed group by ID
     *
     * @param string $id
     * @param ?bool $includeSoftDeleted
     * @return StreamResponse<GeneratedModels\GetFeedGroupResponse>
     * @throws StreamException
     */
    public function getFeedGroup(string $id, ?bool $includeSoftDeleted = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($includeSoftDeleted !== null) {
            $queryParams['include_soft_deleted'] = $includeSoftDeleted;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetFeedGroupResponse::class);
    }
    /**
     * Get an existing feed group or create a new one if it doesn't exist
     *
     * @param string $id
     * @param ?GeneratedModels\GetOrCreateFeedGroupRequest $requestData
     * @return StreamResponse<GeneratedModels\GetOrCreateFeedGroupResponse>
     * @throws StreamException
     */
    public function getOrCreateFeedGroup(string $id, ?GeneratedModels\GetOrCreateFeedGroupRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\GetOrCreateFeedGroupRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\GetOrCreateFeedGroupResponse::class);
    }
    /**
     * Update a feed group by ID
     *
     * @param string $id
     * @param ?GeneratedModels\UpdateFeedGroupRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateFeedGroupResponse>
     * @throws StreamException
     */
    public function updateFeedGroup(string $id, ?GeneratedModels\UpdateFeedGroupRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/feed_groups/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateFeedGroupRequest();
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdateFeedGroupResponse::class);
    }
    /**
     * List persisted feed views for the application.
     *
     * @return StreamResponse<GeneratedModels\ListFeedViewsResponse>
     * @throws StreamException
     */
    public function listFeedViews(): StreamResponse {
        $path = '/api/v2/feeds/feed_views';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListFeedViewsResponse::class);
    }
    /**
     * Create a custom view for a feed group with specific selectors, ranking, or aggregation options
     *
     * @param GeneratedModels\CreateFeedViewRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateFeedViewResponse>
     * @throws StreamException
     */
    public function createFeedView(GeneratedModels\CreateFeedViewRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/feed_views';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateFeedViewResponse::class);
    }
    /**
     * Delete an existing custom feed view
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\DeleteFeedViewResponse>
     * @throws StreamException
     */
    public function deleteFeedView(string $id): StreamResponse {
        $path = '/api/v2/feeds/feed_views/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteFeedViewResponse::class);
    }
    /**
     * Get a feed view by its ID
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\GetFeedViewResponse>
     * @throws StreamException
     */
    public function getFeedView(string $id): StreamResponse {
        $path = '/api/v2/feeds/feed_views/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetFeedViewResponse::class);
    }
    /**
     * Get an existing feed view or create a new one if it doesn't exist
     *
     * @param string $id
     * @param ?GeneratedModels\GetOrCreateFeedViewRequest $requestData
     * @return StreamResponse<GeneratedModels\GetOrCreateFeedViewResponse>
     * @throws StreamException
     */
    public function getOrCreateFeedView(string $id, ?GeneratedModels\GetOrCreateFeedViewRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/feed_views/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\GetOrCreateFeedViewRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\GetOrCreateFeedViewResponse::class);
    }
    /**
     * Update an existing custom feed view with new selectors, ranking, or aggregation options
     *
     * @param string $id
     * @param ?GeneratedModels\UpdateFeedViewRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateFeedViewResponse>
     * @throws StreamException
     */
    public function updateFeedView(string $id, ?GeneratedModels\UpdateFeedViewRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/feed_views/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateFeedViewRequest();
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdateFeedViewResponse::class);
    }
    /**
     * Gets all available feed visibility configurations and their permissions
     *
     * @return StreamResponse<GeneratedModels\ListFeedVisibilitiesResponse>
     * @throws StreamException
     */
    public function listFeedVisibilities(): StreamResponse {
        $path = '/api/v2/feeds/feed_visibilities';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListFeedVisibilitiesResponse::class);
    }
    /**
     * Gets feed visibility configuration and permissions
     *
     * @param string $name
     * @return StreamResponse<GeneratedModels\GetFeedVisibilityResponse>
     * @throws StreamException
     */
    public function getFeedVisibility(string $name): StreamResponse {
        $path = '/api/v2/feeds/feed_visibilities/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetFeedVisibilityResponse::class);
    }
    /**
     * Updates an existing predefined feed visibility configuration
     *
     * @param string $name
     * @param ?GeneratedModels\UpdateFeedVisibilityRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateFeedVisibilityResponse>
     * @throws StreamException
     */
    public function updateFeedVisibility(string $name, ?GeneratedModels\UpdateFeedVisibilityRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/feed_visibilities/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateFeedVisibilityRequest();
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdateFeedVisibilityResponse::class);
    }
    /**
     * Create multiple feeds at once for a given feed group. Client-side, feeds that already exist are returned unchanged. Server-side, an existing feed keeps its owner and any fields the request omits. Feeds that have been deleted are rejected.
     *
     * @param GeneratedModels\CreateFeedsBatchRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateFeedsBatchResponse>
     * @throws StreamException
     */
    public function createFeedsBatch(GeneratedModels\CreateFeedsBatchRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/feeds/batch';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateFeedsBatchResponse::class);
    }
    /**
     * Delete multiple feeds by their IDs. All feeds must exist. This endpoint is server-side only.
     *
     * @param GeneratedModels\DeleteFeedsBatchRequest $requestData
     * @return StreamResponse<GeneratedModels\DeleteFeedsBatchResponse>
     * @throws StreamException
     */
    public function deleteFeedsBatch(GeneratedModels\DeleteFeedsBatchRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/feeds/delete';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\DeleteFeedsBatchResponse::class);
    }
    /**
     * Retrieves own_follows, own_capabilities, and/or own_membership for multiple feeds in a single request. If fields are not specified, all three fields are returned.
     *
     * @param GeneratedModels\OwnBatchRequest $requestData
     * @return StreamResponse<GeneratedModels\OwnBatchResponse>
     * @throws StreamException
     */
    public function ownBatch(GeneratedModels\OwnBatchRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/feeds/own/batch';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\OwnBatchResponse::class);
    }
    /**
     * Query feeds with filter query
     *
     * @param ?GeneratedModels\QueryFeedsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryFeedsResponse>
     * @throws StreamException
     */
    public function queryFeeds(?GeneratedModels\QueryFeedsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/feeds/query';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryFeedsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryFeedsResponse::class);
    }
    /**
     * Retrieve current rate limit status for feeds operations.
     * Returns information about limits, usage, and remaining quota for various feed operations.
     *
     * @param ?string $endpoints
     * @param ?bool $android
     * @param ?bool $ios
     * @param ?bool $web
     * @param ?bool $unity
     * @param ?bool $unityDesktop
     * @param ?bool $unityConsole
     * @param ?bool $serverSide
     * @return StreamResponse<GeneratedModels\GetFeedsRateLimitsResponse>
     * @throws StreamException
     */
    public function getFeedsRateLimits(?string $endpoints = null, ?bool $android = null, ?bool $ios = null, ?bool $web = null, ?bool $unity = null, ?bool $unityDesktop = null, ?bool $unityConsole = null, ?bool $serverSide = null): StreamResponse {
        $path = '/api/v2/feeds/feeds/rate_limits';

        $queryParams = [];
        if ($endpoints !== null) {
            $queryParams['endpoints'] = $endpoints;
        }
        if ($android !== null) {
            $queryParams['android'] = $android;
        }
        if ($ios !== null) {
            $queryParams['ios'] = $ios;
        }
        if ($web !== null) {
            $queryParams['web'] = $web;
        }
        if ($unity !== null) {
            $queryParams['unity'] = $unity;
        }
        if ($unityDesktop !== null) {
            $queryParams['unity_desktop'] = $unityDesktop;
        }
        if ($unityConsole !== null) {
            $queryParams['unity_console'] = $unityConsole;
        }
        if ($serverSide !== null) {
            $queryParams['server_side'] = $serverSide;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetFeedsRateLimitsResponse::class);
    }
    /**
     * Updates a follow's custom data, push preference, and follower role. Source owner can update custom data and push preference. Follower role can only be updated via server-side requests.
     *
     * @param GeneratedModels\UpdateFollowRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateFollowResponse>
     * @throws StreamException
     */
    public function updateFollow(GeneratedModels\UpdateFollowRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/follows';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateFollowResponse::class);
    }
    /**
     * Creates a follow and broadcasts FollowAddedEvent
     *
     * @param GeneratedModels\FollowRequest $requestData
     * @return StreamResponse<GeneratedModels\SingleFollowResponse>
     * @throws StreamException
     */
    public function follow(GeneratedModels\FollowRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/follows';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\SingleFollowResponse::class);
    }
    /**
     * Accepts a pending follow request. Follower role can only be set via server-side requests.
     *
     * @param GeneratedModels\AcceptFollowRequest $requestData
     * @return StreamResponse<GeneratedModels\AcceptFollowResponse>
     * @throws StreamException
     */
    public function acceptFollow(GeneratedModels\AcceptFollowRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/follows/accept';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\AcceptFollowResponse::class);
    }
    /**
     * Creates multiple follows at once and broadcasts FollowAddedEvent for each follow. Deprecated: use GetOrCreateFollows (POST /api/v2/feeds/follows/batch/upsert), which returns existing follows instead of erroring.
     *
     * @param GeneratedModels\FollowBatchRequest $requestData
     * @return StreamResponse<GeneratedModels\FollowBatchResponse>
     * @throws StreamException
     * @deprecated This endpoint is deprecated.
     */
    public function followBatch(GeneratedModels\FollowBatchRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/follows/batch';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\FollowBatchResponse::class);
    }
    /**
     * Creates or updates multiple follows at once. Does not return an error if follows already exist. Broadcasts FollowAddedEvent only for newly created follows.
     *
     * @param GeneratedModels\FollowBatchRequest $requestData
     * @return StreamResponse<GeneratedModels\FollowBatchResponse>
     * @throws StreamException
     */
    public function getOrCreateFollows(GeneratedModels\FollowBatchRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/follows/batch/upsert';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\FollowBatchResponse::class);
    }
    /**
     * Query follows based on filters with pagination and sorting options. Server-side callers may set include_group_counts to also receive accepted following counts keyed by followed feed group. Requires exactly one source_feed / source_fid string equality. HTTP 400 if target_feed appears, if two source FIDs are given, or if $in / $or mentions those keys.
     *
     * @param ?GeneratedModels\QueryFollowsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryFollowsResponse>
     * @throws StreamException
     */
    public function queryFollows(?GeneratedModels\QueryFollowsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/follows/query';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryFollowsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryFollowsResponse::class);
    }
    /**
     * Rejects a pending follow request
     *
     * @param GeneratedModels\RejectFollowRequest $requestData
     * @return StreamResponse<GeneratedModels\RejectFollowResponse>
     * @throws StreamException
     */
    public function rejectFollow(GeneratedModels\RejectFollowRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/follows/reject';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\RejectFollowResponse::class);
    }
    /**
     * Creates a follow if it does not exist, or returns the existing one. Broadcasts feeds.follow.created (FollowCreatedEvent) only when the follow is newly created.
     *
     * @param GeneratedModels\FollowRequest $requestData
     * @return StreamResponse<GeneratedModels\GetOrCreateFollowResponse>
     * @throws StreamException
     */
    public function getOrCreateFollow(GeneratedModels\FollowRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/follows/upsert';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\GetOrCreateFollowResponse::class);
    }
    /**
     * Removes a follow and broadcasts FollowRemovedEvent
     *
     * @param string $source
     * @param string $target
     * @param ?bool $deleteNotificationActivity
     * @param ?bool $keepHistory
     * @param ?bool $enrichOwnFields
     * @return StreamResponse<GeneratedModels\UnfollowResponse>
     * @throws StreamException
     */
    public function unfollow(string $source, string $target, ?bool $deleteNotificationActivity = null, ?bool $keepHistory = null, ?bool $enrichOwnFields = null): StreamResponse {
        $path = '/api/v2/feeds/follows/{source}/{target}';
        $path = str_replace('{source}', (string) $source, $path);
        $path = str_replace('{target}', (string) $target, $path);

        $queryParams = [];
        if ($deleteNotificationActivity !== null) {
            $queryParams['delete_notification_activity'] = $deleteNotificationActivity;
        }
        if ($keepHistory !== null) {
            $queryParams['keep_history'] = $keepHistory;
        }
        if ($enrichOwnFields !== null) {
            $queryParams['enrich_own_fields'] = $enrichOwnFields;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\UnfollowResponse::class);
    }
    /**
     * Create a new membership level with tag-based access controls
     *
     * @param GeneratedModels\CreateMembershipLevelRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateMembershipLevelResponse>
     * @throws StreamException
     */
    public function createMembershipLevel(GeneratedModels\CreateMembershipLevelRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/membership_levels';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateMembershipLevelResponse::class);
    }
    /**
     * Query membership levels with filter query
     *
     * @param ?GeneratedModels\QueryMembershipLevelsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryMembershipLevelsResponse>
     * @throws StreamException
     */
    public function queryMembershipLevels(?GeneratedModels\QueryMembershipLevelsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/membership_levels/query';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryMembershipLevelsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryMembershipLevelsResponse::class);
    }
    /**
     * Delete a membership level by its UUID. This operation is irreversible.
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deleteMembershipLevel(string $id): StreamResponse {
        $path = '/api/v2/feeds/membership_levels/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Update a membership level with partial updates. Only specified fields will be updated.
     *
     * @param string $id
     * @param ?GeneratedModels\UpdateMembershipLevelRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateMembershipLevelResponse>
     * @throws StreamException
     */
    public function updateMembershipLevel(string $id, ?GeneratedModels\UpdateMembershipLevelRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/membership_levels/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateMembershipLevelRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateMembershipLevelResponse::class);
    }
    /**
     * Lists the app's active promotions, also while for_you.trending is off. Not paginated: an app holds at most 20. Server-side only.
     *
     * @return StreamResponse<GeneratedModels\ListPromotedTopicsResponse>
     * @throws StreamException
     */
    public function listPromotedTopics(): StreamResponse {
        $path = '/api/v2/feeds/promoted_topics';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListPromotedTopicsResponse::class);
    }
    /**
     * Promotes topic tags for the trend signal of feed groups with for_you.trending until the TTL passes. Clients watching a For You feed receive a feeds.promoted_topics.updated event. An app holds at most 20 active promotions. Server-side only.
     *
     * @param GeneratedModels\PromoteTopicsRequest $requestData
     * @return StreamResponse<GeneratedModels\PromoteTopicsResponse>
     * @throws StreamException
     */
    public function promoteTopics(GeneratedModels\PromoteTopicsRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/promoted_topics';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\PromoteTopicsResponse::class);
    }
    /**
     * Ends a promotion before it expires, also while for_you.trending is off. Clients watching a For You feed receive a feeds.promoted_topics.updated event. Returns 404 when the promotion is not active. Server-side only.
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\UnpromoteTopicsResponse>
     * @throws StreamException
     */
    public function unpromoteTopics(string $id): StreamResponse {
        $path = '/api/v2/feeds/promoted_topics/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\UnpromoteTopicsResponse::class);
    }
    /**
     * Lists a single user's activity or comment reactions, newest first by default, without activity or comment payloads
     *
     * @param GeneratedModels\QueryFeedsReactionsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryFeedsReactionsResponse>
     * @throws StreamException
     */
    public function queryFeedsReactions(GeneratedModels\QueryFeedsReactionsRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/reactions/query';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryFeedsReactionsResponse::class);
    }
    /**
     * Returns the feeds retention policies configured for the app. Server-side only.
     *
     * @return StreamResponse<GeneratedModels\GetFeedsRetentionPolicyResponse>
     * @throws StreamException
     */
    public function feedsGetRetentionPolicy(): StreamResponse {
        $path = '/api/v2/feeds/retention_policy';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetFeedsRetentionPolicyResponse::class);
    }
    /**
     * Creates or updates a feeds retention policy for the app (an app may have multiple, each scoped to feed groups and, except old-activities, optionally narrowed by filter_conditions). Server-side only.
     *
     * @param GeneratedModels\SetFeedsRetentionPolicyRequest $requestData
     * @return StreamResponse<GeneratedModels\SetFeedsRetentionPolicyResponse>
     * @throws StreamException
     */
    public function feedsSetRetentionPolicy(GeneratedModels\SetFeedsRetentionPolicyRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/retention_policy';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\SetFeedsRetentionPolicyResponse::class);
    }
    /**
     * Removes the named feeds retention policy for the app (an app may hold several). Server-side only.
     *
     * @param GeneratedModels\DeleteFeedsRetentionPolicyRequest $requestData
     * @return StreamResponse<GeneratedModels\DeleteFeedsRetentionPolicyResponse>
     * @throws StreamException
     */
    public function feedsDeleteRetentionPolicy(GeneratedModels\DeleteFeedsRetentionPolicyRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/retention_policy/delete';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\DeleteFeedsRetentionPolicyResponse::class);
    }
    /**
     * Returns filtered and sorted feeds retention cleanup run history for the app. Supports filter_conditions on 'policy' and 'date' fields. Server-side only.
     *
     * @param ?GeneratedModels\GetFeedsRetentionPolicyRunsRequest $requestData
     * @return StreamResponse<GeneratedModels\GetFeedsRetentionPolicyRunsResponse>
     * @throws StreamException
     */
    public function feedsGetRetentionPolicyRuns(?GeneratedModels\GetFeedsRetentionPolicyRunsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/retention_policy/runs';

        $queryParams = [];
        $requestData ??= new GeneratedModels\GetFeedsRetentionPolicyRunsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\GetFeedsRetentionPolicyRunsResponse::class);
    }
    /**
     * Queries revision history for activities and comments
     *
     * @param GeneratedModels\QueryRevisionHistoryRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryRevisionHistoryResponse>
     * @throws StreamException
     */
    public function queryRevisionHistory(GeneratedModels\QueryRevisionHistoryRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/revisions/query';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryRevisionHistoryResponse::class);
    }
    /**
     * Schedule an activity to be published at a future time
     *
     * @param GeneratedModels\ScheduleActivityRequest $requestData
     * @return StreamResponse<GeneratedModels\ScheduleActivityResponse>
     * @throws StreamException
     */
    public function scheduleActivity(GeneratedModels\ScheduleActivityRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/scheduled_activities';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ScheduleActivityResponse::class);
    }
    /**
     * Query scheduled activities ordered by scheduled time
     *
     * @param ?GeneratedModels\QueryScheduledActivitiesRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryScheduledActivitiesResponse>
     * @throws StreamException
     */
    public function queryScheduledActivities(?GeneratedModels\QueryScheduledActivitiesRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/scheduled_activities/query';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryScheduledActivitiesRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryScheduledActivitiesResponse::class);
    }
    /**
     * Cancel a scheduled activity so it is never published
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\DeleteScheduledActivityResponse>
     * @throws StreamException
     */
    public function deleteScheduledActivity(string $id): StreamResponse {
        $path = '/api/v2/feeds/scheduled_activities/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteScheduledActivityResponse::class);
    }
    /**
     * Get a scheduled activity by its ID
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\GetScheduledActivityResponse>
     * @throws StreamException
     */
    public function getScheduledActivity(string $id): StreamResponse {
        $path = '/api/v2/feeds/scheduled_activities/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetScheduledActivityResponse::class);
    }
    /**
     * Change the activity or the publish time of a scheduled activity
     *
     * @param string $id
     * @param ?GeneratedModels\UpdateScheduledActivityRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateScheduledActivityResponse>
     * @throws StreamException
     */
    public function updateScheduledActivity(string $id, ?GeneratedModels\UpdateScheduledActivityRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/scheduled_activities/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateScheduledActivityRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateScheduledActivityResponse::class);
    }
    /**
     * Move the publish time of a scheduled activity to now
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\PublishScheduledActivityNowResponse>
     * @throws StreamException
     */
    public function publishScheduledActivityNow(string $id): StreamResponse {
        $path = '/api/v2/feeds/scheduled_activities/{id}/publish_now';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\PublishScheduledActivityNowResponse::class);
    }
    /**
     * Retrieve For You engagement statistics (reads, users, impressions, clicks, dwell, hides) per view and experiment, aggregated by day.
     * users.total counts user-days.
     * Requires a paid Feeds plan (403 otherwise).
     * limit is the maximum number of series (one per group, view and experiment), not rows; it never cuts a series. A metric's days with no events are omitted from its daily values.
     * This endpoint is not paginated: it is a bounded report over one group's views and experiments for at most 396 days, and limit x days must not exceed 10,000 (the default limit always fits).
     * This endpoint is server-side only.
     *
     * @param GeneratedModels\QueryFeedsEngagementStatsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryFeedsEngagementStatsResponse>
     * @throws StreamException
     */
    public function queryFeedsEngagementStats(GeneratedModels\QueryFeedsEngagementStatsRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/stats/engagement';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryFeedsEngagementStatsResponse::class);
    }
    /**
     * Retrieve usage statistics for feeds including activity count, follow count, and API request count.
     * Returns data aggregated by day with pagination support via from/to date parameters.
     * This endpoint is server-side only.
     *
     * @param ?GeneratedModels\QueryFeedsUsageStatsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryFeedsUsageStatsResponse>
     * @throws StreamException
     */
    public function queryFeedsUsageStats(?GeneratedModels\QueryFeedsUsageStatsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/stats/usage';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryFeedsUsageStatsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryFeedsUsageStatsResponse::class);
    }
    /**
     * Removes multiple follows at once and broadcasts FollowRemovedEvent for each one. Deprecated: use GetOrCreateUnfollows (POST /api/v2/feeds/unfollow/batch/upsert).
     *
     * @param GeneratedModels\UnfollowBatchRequest $requestData
     * @return StreamResponse<GeneratedModels\UnfollowBatchResponse>
     * @throws StreamException
     * @deprecated This endpoint is deprecated.
     */
    public function unfollowBatch(GeneratedModels\UnfollowBatchRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/unfollow/batch';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UnfollowBatchResponse::class);
    }
    /**
     * Removes multiple follows and broadcasts FollowRemovedEvent for each. Does not return an error if follows don't exist.
     *
     * @param GeneratedModels\UnfollowBatchRequest $requestData
     * @return StreamResponse<GeneratedModels\UnfollowBatchResponse>
     * @throws StreamException
     */
    public function getOrCreateUnfollows(GeneratedModels\UnfollowBatchRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/unfollow/batch/upsert';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UnfollowBatchResponse::class);
    }
    /**
     * Removes a follow and broadcasts feeds.follow.deleted (FollowDeletedEvent). Does not return an error if the follow does not exist.
     *
     * @param GeneratedModels\GetOrCreateUnfollowRequest $requestData
     * @return StreamResponse<GeneratedModels\GetOrCreateUnfollowResponse>
     * @throws StreamException
     */
    public function getOrCreateUnfollow(GeneratedModels\GetOrCreateUnfollowRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/unfollow/upsert';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\GetOrCreateUnfollowResponse::class);
    }
    /**
     * Delete all feed data for a user including: feeds, activities, follows, comments, feed reactions, bookmark folders, bookmarks, and collections owned by the user
     *
     * @param string $userID
     * @param ?GeneratedModels\DeleteFeedUserDataRequest $requestData
     * @return StreamResponse<GeneratedModels\DeleteFeedUserDataResponse>
     * @throws StreamException
     */
    public function deleteFeedUserData(string $userID, ?GeneratedModels\DeleteFeedUserDataRequest $requestData = null): StreamResponse {
        $path = '/api/v2/feeds/users/{user_id}/delete';
        $path = str_replace('{user_id}', (string) $userID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\DeleteFeedUserDataRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\DeleteFeedUserDataResponse::class);
    }
    /**
     * Export all feed data for a user including: user profile, feeds, activities, follows, comments, feed reactions, bookmark folders, bookmarks, and collections owned by the user
     *
     * @param string $userID
     * @return StreamResponse<GeneratedModels\ExportFeedUserDataResponse>
     * @throws StreamException
     */
    public function exportFeedUserData(string $userID): StreamResponse {
        $path = '/api/v2/feeds/users/{user_id}/export';
        $path = str_replace('{user_id}', (string) $userID, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ExportFeedUserDataResponse::class);
    }
    /**
     * Removes the given interest tags from a user, whether they were set manually or computed from reactions. A removed computed tag returns on the next recomputation if the user's reactions still support it; to keep a tag out of ranking for good, set it with a weight of 0 or below instead. Client-side callers may only manage their own interests; server-side callers may manage any user. Returns the user's remaining interests.
     *
     * @param string $userID
     * @param array $tags
     * @return StreamResponse<GeneratedModels\DeleteUserInterestsResponse>
     * @throws StreamException
     */
    public function deleteUserInterests(string $userID, array $tags): StreamResponse {
        $path = '/api/v2/feeds/users/{user_id}/interests';
        $path = str_replace('{user_id}', (string) $userID, $path);

        $queryParams = [];
        if ($tags !== null) {
            $queryParams['tags'] = $tags;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteUserInterestsResponse::class);
    }
    /**
     * Returns the user's interest tags with their ranking weights: tags computed from the activities the user reacted to and tags set manually through the API. Client-side callers may only read their own interests; server-side callers may fetch any user. Results are sorted by descending weight, then manually set tags before computed ones, then descending count, then alphabetically by tag.
     *
     * @param string $userID
     * @param ?int $limit
     * @return StreamResponse<GeneratedModels\GetUserInterestsResponse>
     * @throws StreamException
     */
    public function getUserInterests(string $userID, ?int $limit = null): StreamResponse {
        $path = '/api/v2/feeds/users/{user_id}/interests';
        $path = str_replace('{user_id}', (string) $userID, $path);

        $queryParams = [];
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetUserInterestsResponse::class);
    }
    /**
     * Adds or updates interest tags on a user with explicit ranking weights. Tags set this way rank above the tags computed from the user's reactions at equal weight and are never overwritten by them. Client-side callers may only manage their own interests; server-side callers may manage any user. Returns the user's full interest list after the write.
     *
     * @param string $userID
     * @param GeneratedModels\UpsertUserInterestsRequest $requestData
     * @return StreamResponse<GeneratedModels\UpsertUserInterestsResponse>
     * @throws StreamException
     */
    public function upsertUserInterests(string $userID, GeneratedModels\UpsertUserInterestsRequest $requestData): StreamResponse {
        $path = '/api/v2/feeds/users/{user_id}/interests';
        $path = str_replace('{user_id}', (string) $userID, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpsertUserInterestsResponse::class);
    }
    /**
     * Returns the topics trending in the app, ranked for the user: the trend of a tag scaled by the user's interest weight in it. Tags the user has a negative weight for are left out. Empty for apps without for_you.trending. Client-side callers may only read their own.
     *
     * @param string $userID
     * @param ?int $limit
     * @return StreamResponse<GeneratedModels\GetTrendingTopicsResponse>
     * @throws StreamException
     */
    public function getTrendingTopics(string $userID, ?int $limit = null): StreamResponse {
        $path = '/api/v2/feeds/users/{user_id}/trending_topics';
        $path = str_replace('{user_id}', (string) $userID, $path);

        $queryParams = [];
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetTrendingTopicsResponse::class);
    }
}
