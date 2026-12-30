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
trait ChatTrait
{
    /**
     * Creates a campaign
     *
     * @param GeneratedModels\CreateCampaignRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateCampaignResponse>
     * @throws StreamException
     */
    public function createCampaign(GeneratedModels\CreateCampaignRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/campaigns';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateCampaignResponse::class);
    }
    /**
     * Query campaigns with filter query
     *
     * @param ?GeneratedModels\QueryCampaignsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryCampaignsResponse>
     * @throws StreamException
     */
    public function queryCampaigns(?GeneratedModels\QueryCampaignsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/campaigns/query';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryCampaignsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryCampaignsResponse::class);
    }
    /**
     * Delete campaign
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\DeleteCampaignResponse>
     * @throws StreamException
     */
    public function deleteCampaign(string $id): StreamResponse {
        $path = '/api/v2/chat/campaigns/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteCampaignResponse::class);
    }
    /**
     * Get campaign by ID.
     *
     * @param string $id
     * @param ?string $prev
     * @param ?string $next
     * @param ?int $limit
     * @return StreamResponse<GeneratedModels\GetCampaignResponse>
     * @throws StreamException
     */
    public function getCampaign(string $id, ?string $prev = null, ?string $next = null, ?int $limit = null): StreamResponse {
        $path = '/api/v2/chat/campaigns/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($prev !== null) {
            $queryParams['prev'] = $prev;
        }
        if ($next !== null) {
            $queryParams['next'] = $next;
        }
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetCampaignResponse::class);
    }
    /**
     * Updates a campaign
     *
     * @param string $id
     * @param GeneratedModels\UpdateCampaignRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateCampaignResponse>
     * @throws StreamException
     */
    public function updateCampaign(string $id, GeneratedModels\UpdateCampaignRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/campaigns/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdateCampaignResponse::class);
    }
    /**
     * Starts or schedules a campaign
     *
     * @param string $id
     * @param ?GeneratedModels\StartCampaignRequest $requestData
     * @return StreamResponse<GeneratedModels\StartCampaignResponse>
     * @throws StreamException
     */
    public function startCampaign(string $id, ?GeneratedModels\StartCampaignRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/campaigns/{id}/start';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\StartCampaignRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\StartCampaignResponse::class);
    }
    /**
     * Stops a campaign
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\StopCampaignResponse>
     * @throws StreamException
     */
    public function stopCampaign(string $id): StreamResponse {
        $path = '/api/v2/chat/campaigns/{id}/stop';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\StopCampaignResponse::class);
    }
    /**
     * Query channels with filter query
     *
     * @param ?GeneratedModels\QueryChannelsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryChannelsResponse>
     * @throws StreamException
     */
    public function queryChannels(?GeneratedModels\QueryChannelsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryChannelsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryChannelsResponse::class);
    }
    /**
     * Update channels in batch. By default returns task_id for an asynchronous task. With synchronous: true, updateData and hide accept at most 100 explicit CIDs (hide also at most 10 distinct members) and return success_channels_count of channels selected after the database write completes, without task_id. A synchronous hide where none of the member users exist hides nothing and omits success_channels_count. Always poll a returned task_id, including when an older node ignores synchronous.
     * Sends events:
     * - channel.frozen
     * - channel.hidden
     * - channel.unfrozen
     * - channel.updated
     * - channel.visible
     * - member.added
     * - member.removed
     * - member.updated
     *
     * @param GeneratedModels\ChannelBatchUpdateRequest $requestData
     * @return StreamResponse<GeneratedModels\ChannelBatchUpdateResponse>
     * @throws StreamException
     */
    public function channelBatchUpdate(GeneratedModels\ChannelBatchUpdateRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/channels/batch';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\ChannelBatchUpdateResponse::class);
    }
    /**
     * Allows to delete several channels at once asynchronously
     * Sends events:
     * - channel.deleted
     *
     * @param GeneratedModels\DeleteChannelsRequest $requestData
     * @return StreamResponse<GeneratedModels\DeleteChannelsResponse>
     * @throws StreamException
     */
    public function deleteChannels(GeneratedModels\DeleteChannelsRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/channels/delete';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\DeleteChannelsResponse::class);
    }
    /**
     * Lists soft-deleted channels, ordered by created_at. Server-side only. Without a filter it lists every soft-deleted channel of the app; filter by team to scope it to one tenant. To permanently remove the returned channels, pass their cids to Delete channels (POST /channels/delete) with hard_delete set to true; the single-channel Delete channel endpoint does not accept soft-deleted channels.
     *
     * @param ?GeneratedModels\QueryDeletedChannelsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryDeletedChannelsResponse>
     * @throws StreamException
     */
    public function queryDeletedChannels(?GeneratedModels\QueryDeletedChannelsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/deleted';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryDeletedChannelsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryDeletedChannelsResponse::class);
    }
    /**
     * Mark the status of a channel message delivered.
     *
     * @param ?GeneratedModels\MarkDeliveredRequest $requestData
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\MarkDeliveredResponse>
     * @throws StreamException
     */
    public function markDelivered(?GeneratedModels\MarkDeliveredRequest $requestData = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/chat/channels/delivered';

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData ??= new GeneratedModels\MarkDeliveredRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\MarkDeliveredResponse::class);
    }
    /**
     * Query channels grouped into predefined buckets. Only available for enterprise apps.
     *
     * @param ?GeneratedModels\GroupedQueryChannelsRequest $requestData
     * @return StreamResponse<GeneratedModels\GroupedQueryChannelsResponse>
     * @throws StreamException
     */
    public function groupedQueryChannels(?GeneratedModels\GroupedQueryChannelsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/grouped';

        $queryParams = [];
        $requestData ??= new GeneratedModels\GroupedQueryChannelsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\GroupedQueryChannelsResponse::class);
    }
    /**
     * Marks channels as read up to the specific message. If no channels is given, mark all channel as read
     * Sends events:
     * - message.read
     *
     * @param ?GeneratedModels\MarkChannelsReadRequest $requestData
     * @return StreamResponse<GeneratedModels\MarkReadResponse>
     * @throws StreamException
     */
    public function markChannelsRead(?GeneratedModels\MarkChannelsReadRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/read';

        $queryParams = [];
        $requestData ??= new GeneratedModels\MarkChannelsReadRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\MarkReadResponse::class);
    }
    /**
     * This Method creates a channel or returns an existing one with matching attributes
     * Sends events:
     * - channel.created
     * - member.added
     * - member.removed
     * - member.updated
     * - user.watching.start
     *
     * @param string $type
     * @param ?GeneratedModels\ChannelGetOrCreateRequest $requestData
     * @return StreamResponse<GeneratedModels\ChannelStateResponse>
     * @throws StreamException
     */
    public function getOrCreateDistinctChannel(string $type, ?GeneratedModels\ChannelGetOrCreateRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/query';
        $path = str_replace('{type}', (string) $type, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\ChannelGetOrCreateRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ChannelStateResponse::class);
    }
    /**
     * Deletes channel
     * Sends events:
     * - channel.deleted
     *
     * @param string $type
     * @param string $id
     * @param ?bool $hardDelete
     * @param ?bool $skipTruncate
     * @return StreamResponse<GeneratedModels\DeleteChannelResponse>
     * @throws StreamException
     */
    public function deleteChannel(string $type, string $id, ?bool $hardDelete = null, ?bool $skipTruncate = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($hardDelete !== null) {
            $queryParams['hard_delete'] = $hardDelete;
        }
        if ($skipTruncate !== null) {
            $queryParams['skip_truncate'] = $skipTruncate;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteChannelResponse::class);
    }
    /**
     * Returns a channel by its CID without creating it. Responds with 404 when the channel does not exist, so it doubles as an existence check. Pass state=true to also load messages, read state and watchers, and the messages_id_* parameters to page those messages by message ID. Server-side requests can set include_soft_deleted_channel to read a soft-deleted channel and the messages its deletion hid; members are not returned for a deleted channel.
     *
     * @param string $type
     * @param string $id
     * @param ?bool $state
     * @param ?int $messagesLimit
     * @param ?int $membersLimit
     * @param ?int $watchersLimit
     * @param ?string $messagesIDLt
     * @param ?string $messagesIDLte
     * @param ?string $messagesIDGt
     * @param ?string $messagesIDGte
     * @param ?string $messagesIDAround
     * @param ?bool $includeSoftDeletedChannel
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\ChannelStateResponse>
     * @throws StreamException
     */
    public function getChannel(string $type, string $id, ?bool $state = null, ?int $messagesLimit = null, ?int $membersLimit = null, ?int $watchersLimit = null, ?string $messagesIDLt = null, ?string $messagesIDLte = null, ?string $messagesIDGt = null, ?string $messagesIDGte = null, ?string $messagesIDAround = null, ?bool $includeSoftDeletedChannel = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($state !== null) {
            $queryParams['state'] = $state;
        }
        if ($messagesLimit !== null) {
            $queryParams['messages_limit'] = $messagesLimit;
        }
        if ($membersLimit !== null) {
            $queryParams['members_limit'] = $membersLimit;
        }
        if ($watchersLimit !== null) {
            $queryParams['watchers_limit'] = $watchersLimit;
        }
        if ($messagesIDLt !== null) {
            $queryParams['messages_id_lt'] = $messagesIDLt;
        }
        if ($messagesIDLte !== null) {
            $queryParams['messages_id_lte'] = $messagesIDLte;
        }
        if ($messagesIDGt !== null) {
            $queryParams['messages_id_gt'] = $messagesIDGt;
        }
        if ($messagesIDGte !== null) {
            $queryParams['messages_id_gte'] = $messagesIDGte;
        }
        if ($messagesIDAround !== null) {
            $queryParams['messages_id_around'] = $messagesIDAround;
        }
        if ($includeSoftDeletedChannel !== null) {
            $queryParams['include_soft_deleted_channel'] = $includeSoftDeletedChannel;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ChannelStateResponse::class);
    }
    /**
     * Updates certain fields of the channel
     * Sends events:
     * - channel.updated
     *
     * @param string $type
     * @param string $id
     * @param ?GeneratedModels\UpdateChannelPartialRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateChannelPartialResponse>
     * @throws StreamException
     */
    public function updateChannelPartial(string $type, string $id, ?GeneratedModels\UpdateChannelPartialRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateChannelPartialRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateChannelPartialResponse::class);
    }
    /**
     * Change channel data
     * Sends events:
     * - channel.updated
     * - member.added
     * - member.removed
     * - member.updated
     * - message.new
     *
     * @param string $type
     * @param string $id
     * @param ?GeneratedModels\UpdateChannelRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateChannelResponse>
     * @throws StreamException
     */
    public function updateChannel(string $type, string $id, ?GeneratedModels\UpdateChannelRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateChannelRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UpdateChannelResponse::class);
    }
    /**
     * Lists the users banned from a channel, by a ban on the channel or by a future channel ban issued by the channel's creator, with one entry per user
     *
     * @param string $type
     * @param string $id
     * @param ?GeneratedModels\QueryChannelBansRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryChannelBansResponse>
     * @throws StreamException
     */
    public function queryChannelBans(string $type, string $id, ?GeneratedModels\QueryChannelBansRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/bans/query';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryChannelBansRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryChannelBansResponse::class);
    }
    /**
     * Deletes a draft
     * Sends events:
     * - draft.deleted
     *
     * @param string $type
     * @param string $id
     * @param ?string $parentID
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deleteDraft(string $type, string $id, ?string $parentID = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/draft';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($parentID !== null) {
            $queryParams['parent_id'] = $parentID;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Get a draft
     *
     * @param string $type
     * @param string $id
     * @param ?string $parentID
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\GetDraftResponse>
     * @throws StreamException
     */
    public function getDraft(string $type, string $id, ?string $parentID = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/draft';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($parentID !== null) {
            $queryParams['parent_id'] = $parentID;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetDraftResponse::class);
    }
    /**
     * Creates a draft
     * Sends events:
     * - draft.updated
     *
     * @param string $type
     * @param string $id
     * @param GeneratedModels\CreateDraftRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateDraftResponse>
     * @throws StreamException
     */
    public function createDraft(string $type, string $id, GeneratedModels\CreateDraftRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/draft';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateDraftResponse::class);
    }
    /**
     * Sends event to the channel
     *
     * @param string $type
     * @param string $id
     * @param GeneratedModels\SendEventRequest $requestData
     * @return StreamResponse<GeneratedModels\EventResponse>
     * @throws StreamException
     */
    public function sendEvent(string $type, string $id, GeneratedModels\SendEventRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/event';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\EventResponse::class);
    }
    /**
     * Deletes previously uploaded file
     *
     * @param string $type
     * @param string $id
     * @param ?string $url
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deleteChannelFile(string $type, string $id, ?string $url = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/file';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($url !== null) {
            $queryParams['url'] = $url;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Uploads file
     *
     * @param string $type
     * @param string $id
     * @param ?GeneratedModels\UploadChannelFileRequest $requestData
     * @return StreamResponse<GeneratedModels\UploadChannelFileResponse>
     * @throws StreamException
     */
    public function uploadChannelFile(string $type, string $id, ?GeneratedModels\UploadChannelFileRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/file';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UploadChannelFileRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UploadChannelFileResponse::class);
    }
    /**
     * Forks an agent channel at one of its messages: creates a new agent channel holding a copy of the messages a client sees up to it, itself included, with their replies up to it. The source channel is not changed. Reactions, pins, polls, read state, mutes, reminders, moderation flags and edit history are not copied. Fork only at a message the agent has finished writing. The request copies the newest 100 messages and their replies, so the fork is usable when it returns (fewer when the newest 1,000 messages are mostly deleted or hidden); older history is copied by a background task (`fork.status` is `backfilling`, `fork.task_id` names the task) and `channel.forked` is sent once every message is copied. A retry with the same channel ID and message returns the fork. Only available for the `agent` channel type.
     * Sends events:
     * - channel.created
     * - channel.forked
     *
     * @param string $type
     * @param string $id
     * @param GeneratedModels\ForkChannelRequest $requestData
     * @return StreamResponse<GeneratedModels\ForkChannelResponse>
     * @throws StreamException
     */
    public function forkChannel(string $type, string $id, GeneratedModels\ForkChannelRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/fork';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ForkChannelResponse::class);
    }
    /**
     * Maps messages of a fork's source channel to their copies in the fork. Call it on the fork. A source message the fork holds no copy of is left out of the map.
     *
     * @param string $type
     * @param string $id
     * @param GeneratedModels\ForkMessageIDsRequest $requestData
     * @return StreamResponse<GeneratedModels\ForkMessageIDsResponse>
     * @throws StreamException
     */
    public function forkMessageIDs(string $type, string $id, GeneratedModels\ForkMessageIDsRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/fork/message_ids';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ForkMessageIDsResponse::class);
    }
    /**
     * Marks channel as hidden for current user
     * Sends events:
     * - channel.hidden
     *
     * @param string $type
     * @param string $id
     * @param ?GeneratedModels\HideChannelRequest $requestData
     * @return StreamResponse<GeneratedModels\HideChannelResponse>
     * @throws StreamException
     */
    public function hideChannel(string $type, string $id, ?GeneratedModels\HideChannelRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/hide';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\HideChannelRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\HideChannelResponse::class);
    }
    /**
     * Deletes previously uploaded image
     *
     * @param string $type
     * @param string $id
     * @param ?string $url
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deleteChannelImage(string $type, string $id, ?string $url = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/image';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($url !== null) {
            $queryParams['url'] = $url;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Uploads image
     *
     * @param string $type
     * @param string $id
     * @param ?GeneratedModels\UploadChannelRequest $requestData
     * @return StreamResponse<GeneratedModels\UploadChannelResponse>
     * @throws StreamException
     */
    public function uploadChannelImage(string $type, string $id, ?GeneratedModels\UploadChannelRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/image';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UploadChannelRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UploadChannelResponse::class);
    }
    /**
     *
     * @param string $type
     * @param string $id
     * @param ?GeneratedModels\UpdateMemberPartialRequest $requestData
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\UpdateMemberPartialResponse>
     * @throws StreamException
     */
    public function updateMemberPartial(string $type, string $id, ?GeneratedModels\UpdateMemberPartialRequest $requestData = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/member';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData ??= new GeneratedModels\UpdateMemberPartialRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateMemberPartialResponse::class);
    }
    /**
     * Sends new message to the specified channel
     * Sends events:
     * - channel.visible
     * - message.new
     * - message.updated
     * - scheduled_message.created
     *
     * @param string $type
     * @param string $id
     * @param GeneratedModels\SendMessageRequest $requestData
     * @return StreamResponse<GeneratedModels\SendMessageResponse>
     * @throws StreamException
     */
    public function sendMessage(string $type, string $id, GeneratedModels\SendMessageRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/message';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\SendMessageResponse::class);
    }
    /**
     * Returns list messages found by IDs
     *
     * @param string $type
     * @param string $id
     * @param array $ids
     * @param ?array $memberCustomInclude
     * @return StreamResponse<GeneratedModels\GetManyMessagesResponse>
     * @throws StreamException
     */
    public function getManyMessages(string $type, string $id, array $ids, ?array $memberCustomInclude = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/messages';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($ids !== null) {
            $queryParams['ids'] = $ids;
        }
        if ($memberCustomInclude !== null) {
            $queryParams['member_custom_include'] = $memberCustomInclude;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetManyMessagesResponse::class);
    }
    /**
     * Returns pinned messages for the channel
     *
     * @param string $type
     * @param string $id
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $idGte
     * @param ?string $idGt
     * @param ?string $idLte
     * @param ?string $idLt
     * @param ?\DateTime $pinnedAtAfterOrEqual
     * @param ?\DateTime $pinnedAtAfter
     * @param ?\DateTime $pinnedAtBeforeOrEqual
     * @param ?\DateTime $pinnedAtBefore
     * @param ?string $idAround
     * @param ?\DateTime $pinnedAtAround
     * @param ?string $userID
     * @param ?array $sort
     * @param ?array $memberCustomInclude
     * @return StreamResponse<GeneratedModels\GetPinnedMessagesResponse>
     * @throws StreamException
     */
    public function getPinnedMessages(string $type, string $id, ?int $limit = null, ?int $offset = null, ?string $idGte = null, ?string $idGt = null, ?string $idLte = null, ?string $idLt = null, ?\DateTime $pinnedAtAfterOrEqual = null, ?\DateTime $pinnedAtAfter = null, ?\DateTime $pinnedAtBeforeOrEqual = null, ?\DateTime $pinnedAtBefore = null, ?string $idAround = null, ?\DateTime $pinnedAtAround = null, ?string $userID = null, ?array $sort = null, ?array $memberCustomInclude = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/pinned_messages';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        if ($offset !== null) {
            $queryParams['offset'] = $offset;
        }
        if ($idGte !== null) {
            $queryParams['id_gte'] = $idGte;
        }
        if ($idGt !== null) {
            $queryParams['id_gt'] = $idGt;
        }
        if ($idLte !== null) {
            $queryParams['id_lte'] = $idLte;
        }
        if ($idLt !== null) {
            $queryParams['id_lt'] = $idLt;
        }
        if ($pinnedAtAfterOrEqual !== null) {
            $queryParams['pinned_at_after_or_equal'] = $pinnedAtAfterOrEqual;
        }
        if ($pinnedAtAfter !== null) {
            $queryParams['pinned_at_after'] = $pinnedAtAfter;
        }
        if ($pinnedAtBeforeOrEqual !== null) {
            $queryParams['pinned_at_before_or_equal'] = $pinnedAtBeforeOrEqual;
        }
        if ($pinnedAtBefore !== null) {
            $queryParams['pinned_at_before'] = $pinnedAtBefore;
        }
        if ($idAround !== null) {
            $queryParams['id_around'] = $idAround;
        }
        if ($pinnedAtAround !== null) {
            $queryParams['pinned_at_around'] = $pinnedAtAround;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        if ($sort !== null) {
            $queryParams['sort'] = $sort;
        }
        if ($memberCustomInclude !== null) {
            $queryParams['member_custom_include'] = $memberCustomInclude;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetPinnedMessagesResponse::class);
    }
    /**
     * This Method creates a channel or returns an existing one with matching attributes
     * Sends events:
     * - channel.created
     * - member.added
     * - member.removed
     * - member.updated
     * - user.watching.start
     *
     * @param string $type
     * @param string $id
     * @param ?GeneratedModels\ChannelGetOrCreateRequest $requestData
     * @return StreamResponse<GeneratedModels\ChannelStateResponse>
     * @throws StreamException
     */
    public function getOrCreateChannel(string $type, string $id, ?GeneratedModels\ChannelGetOrCreateRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/query';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\ChannelGetOrCreateRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ChannelStateResponse::class);
    }
    /**
     * Marks channel as read up to the specific message
     * Sends events:
     * - message.read
     *
     * @param string $type
     * @param string $id
     * @param ?GeneratedModels\MarkReadRequest $requestData
     * @return StreamResponse<GeneratedModels\MarkReadResponse>
     * @throws StreamException
     */
    public function markRead(string $type, string $id, ?GeneratedModels\MarkReadRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/read';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\MarkReadRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\MarkReadResponse::class);
    }
    /**
     * Rewinds an agent channel to one of its messages: every message created after it, and the message itself when `inclusive` is set, is hidden from every read. The messages are kept and can still be exported. Only available for the `agent` channel type.
     * Sends events:
     * - channel.rewound
     *
     * @param string $type
     * @param string $id
     * @param GeneratedModels\RewindChannelRequest $requestData
     * @return StreamResponse<GeneratedModels\RewindChannelResponse>
     * @throws StreamException
     */
    public function rewindChannel(string $type, string $id, GeneratedModels\RewindChannelRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/rewind';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\RewindChannelResponse::class);
    }
    /**
     * Shows previously hidden channel
     * Sends events:
     * - channel.visible
     *
     * @param string $type
     * @param string $id
     * @param ?GeneratedModels\ShowChannelRequest $requestData
     * @return StreamResponse<GeneratedModels\ShowChannelResponse>
     * @throws StreamException
     */
    public function showChannel(string $type, string $id, ?GeneratedModels\ShowChannelRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/show';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\ShowChannelRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ShowChannelResponse::class);
    }
    /**
     * Truncates messages from a channel. Can be applied to the entire channel or scoped to specific members.
     * Sends events:
     * - channel.truncated
     *
     * @param string $type
     * @param string $id
     * @param ?GeneratedModels\TruncateChannelRequest $requestData
     * @return StreamResponse<GeneratedModels\TruncateChannelResponse>
     * @throws StreamException
     */
    public function truncateChannel(string $type, string $id, ?GeneratedModels\TruncateChannelRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/truncate';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\TruncateChannelRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\TruncateChannelResponse::class);
    }
    /**
     * Marks channel as unread from a specific message, or as soft unread (a dot without a counter) when no message_id, message_timestamp or thread_id is given
     *
     * @param string $type
     * @param string $id
     * @param ?GeneratedModels\MarkUnreadRequest $requestData
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function markUnread(string $type, string $id, ?GeneratedModels\MarkUnreadRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channels/{type}/{id}/unread';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\MarkUnreadRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Lists all available channel types
     *
     * @return StreamResponse<GeneratedModels\ListChannelTypesResponse>
     * @throws StreamException
     */
    public function listChannelTypes(): StreamResponse {
        $path = '/api/v2/chat/channeltypes';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListChannelTypesResponse::class);
    }
    /**
     * Creates new channel type
     *
     * @param GeneratedModels\CreateChannelTypeRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateChannelTypeResponse>
     * @throws StreamException
     */
    public function createChannelType(GeneratedModels\CreateChannelTypeRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/channeltypes';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateChannelTypeResponse::class);
    }
    /**
     * Deletes channel type
     *
     * @param string $name
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deleteChannelType(string $name): StreamResponse {
        $path = '/api/v2/chat/channeltypes/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Gets channel type
     *
     * @param string $name
     * @return StreamResponse<GeneratedModels\GetChannelTypeResponse>
     * @throws StreamException
     */
    public function getChannelType(string $name): StreamResponse {
        $path = '/api/v2/chat/channeltypes/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetChannelTypeResponse::class);
    }
    /**
     * Updates channel type
     *
     * @param string $name
     * @param ?GeneratedModels\UpdateChannelTypeRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateChannelTypeResponse>
     * @throws StreamException
     */
    public function updateChannelType(string $name, ?GeneratedModels\UpdateChannelTypeRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/channeltypes/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateChannelTypeRequest();
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdateChannelTypeResponse::class);
    }
    /**
     * Returns all custom commands
     *
     * @return StreamResponse<GeneratedModels\ListCommandsResponse>
     * @throws StreamException
     */
    public function listCommands(): StreamResponse {
        $path = '/api/v2/chat/commands';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListCommandsResponse::class);
    }
    /**
     * Creates custom chat command
     *
     * @param GeneratedModels\CreateCommandRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateCommandResponse>
     * @throws StreamException
     */
    public function createCommand(GeneratedModels\CreateCommandRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/commands';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateCommandResponse::class);
    }
    /**
     * Deletes custom chat command
     *
     * @param string $name
     * @return StreamResponse<GeneratedModels\DeleteCommandResponse>
     * @throws StreamException
     */
    public function deleteCommand(string $name): StreamResponse {
        $path = '/api/v2/chat/commands/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteCommandResponse::class);
    }
    /**
     * Returns custom command by its name
     *
     * @param string $name
     * @return StreamResponse<GeneratedModels\GetCommandResponse>
     * @throws StreamException
     */
    public function getCommand(string $name): StreamResponse {
        $path = '/api/v2/chat/commands/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetCommandResponse::class);
    }
    /**
     * Updates custom chat command
     *
     * @param string $name
     * @param GeneratedModels\UpdateCommandRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateCommandResponse>
     * @throws StreamException
     */
    public function updateCommand(string $name, GeneratedModels\UpdateCommandRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/commands/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdateCommandResponse::class);
    }
    /**
     * Queries draft messages for a user
     *
     * @param ?GeneratedModels\QueryDraftsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryDraftsResponse>
     * @throws StreamException
     */
    public function queryDrafts(?GeneratedModels\QueryDraftsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/drafts/query';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryDraftsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryDraftsResponse::class);
    }
    /**
     * Exports every message of the app in a time window to CSV files. The window is half-open: `since` is included and `until` is excluded, and it spans at most 7 days. One export per app runs at a time; a second request while one is pending or running gets a 400 that names the running task. Read the status and the result files through `GET /tasks/{id}`.
     *
     * @param GeneratedModels\ExportMessagesRequest $requestData
     * @return StreamResponse<GeneratedModels\ExportMessagesResponse>
     * @throws StreamException
     */
    public function exportMessages(GeneratedModels\ExportMessagesRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/export/messages';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ExportMessagesResponse::class);
    }
    /**
     * Exports channel data to a JSON or CSV file (CSV requires version=v2)
     *
     * @param GeneratedModels\ExportChannelsRequest $requestData
     * @return StreamResponse<GeneratedModels\ExportChannelsResponse>
     * @throws StreamException
     */
    public function exportChannels(GeneratedModels\ExportChannelsRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/export_channels';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ExportChannelsResponse::class);
    }
    /**
     * Returns the app's default history window and the teams with full history. Only for apps with the history window enabled; other apps get 403. Server-side only.
     *
     * @return StreamResponse<GeneratedModels\GetHistoryWindowTeamsResponse>
     * @throws StreamException
     */
    public function getHistoryWindowTeams(): StreamResponse {
        $path = '/api/v2/chat/history_window/teams';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetHistoryWindowTeamsResponse::class);
    }
    /**
     * Gives up to ten teams full history. Only for apps with the history window enabled; other apps get 403. Server-side only.
     *
     * @param GeneratedModels\SetHistoryWindowTeamsRequest $requestData
     * @return StreamResponse<GeneratedModels\SetHistoryWindowTeamsResponse>
     * @throws StreamException
     */
    public function setHistoryWindowTeams(GeneratedModels\SetHistoryWindowTeamsRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/history_window/teams';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\SetHistoryWindowTeamsResponse::class);
    }
    /**
     * Puts up to ten teams back on the app's default history window. Only for apps with the history window enabled; other apps get 403. Server-side only.
     *
     * @param GeneratedModels\DeleteHistoryWindowTeamsRequest $requestData
     * @return StreamResponse<GeneratedModels\DeleteHistoryWindowTeamsResponse>
     * @throws StreamException
     */
    public function deleteHistoryWindowTeams(GeneratedModels\DeleteHistoryWindowTeamsRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/history_window/teams/delete';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\DeleteHistoryWindowTeamsResponse::class);
    }
    /**
     * Find and filter channel members
     *
     * @param ?GeneratedModels\QueryMembersPayload $payload
     * @return StreamResponse<GeneratedModels\MembersResponse>
     * @throws StreamException
     */
    public function queryMembers(?GeneratedModels\QueryMembersPayload $payload = null): StreamResponse {
        $path = '/api/v2/chat/members';

        $queryParams = [];
        if ($payload !== null) {
            try {
                $queryParams['payload'] = json_encode($payload, JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                throw new StreamException('Failed to encode query parameter "payload" to JSON: ' . $e->getMessage());
            }
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\MembersResponse::class);
    }
    /**
     * Queries history for one message
     *
     * @param GeneratedModels\QueryMessageHistoryRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryMessageHistoryResponse>
     * @throws StreamException
     */
    public function queryMessageHistory(GeneratedModels\QueryMessageHistoryRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/messages/history';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryMessageHistoryResponse::class);
    }
    /**
     * Deletes message
     * Sends events:
     * - message.deleted
     *
     * @param string $id
     * @param ?bool $hard
     * @param ?string $deletedBy
     * @param ?bool $deleteForMe
     * @param ?bool $unlessRead
     * @return StreamResponse<GeneratedModels\DeleteMessageResponse>
     * @throws StreamException
     */
    public function deleteMessage(string $id, ?bool $hard = null, ?string $deletedBy = null, ?bool $deleteForMe = null, ?bool $unlessRead = null): StreamResponse {
        $path = '/api/v2/chat/messages/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($hard !== null) {
            $queryParams['hard'] = $hard;
        }
        if ($deletedBy !== null) {
            $queryParams['deleted_by'] = $deletedBy;
        }
        if ($deleteForMe !== null) {
            $queryParams['delete_for_me'] = $deleteForMe;
        }
        if ($unlessRead !== null) {
            $queryParams['unless_read'] = $unlessRead;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteMessageResponse::class);
    }
    /**
     * Returns message by ID
     *
     * @param string $id
     * @param ?bool $showDeletedMessage
     * @return StreamResponse<GeneratedModels\GetMessageResponse>
     * @throws StreamException
     */
    public function getMessage(string $id, ?bool $showDeletedMessage = null): StreamResponse {
        $path = '/api/v2/chat/messages/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($showDeletedMessage !== null) {
            $queryParams['show_deleted_message'] = $showDeletedMessage;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetMessageResponse::class);
    }
    /**
     * Updates message with new data
     * Sends events:
     * - message.updated
     *
     * @param string $id
     * @param GeneratedModels\UpdateMessageRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateMessageResponse>
     * @throws StreamException
     */
    public function updateMessage(string $id, GeneratedModels\UpdateMessageRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/messages/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UpdateMessageResponse::class);
    }
    /**
     * Updates certain fields of the message
     * Sends events:
     * - message.updated
     *
     * @param string $id
     * @param ?GeneratedModels\UpdateMessagePartialRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateMessagePartialResponse>
     * @throws StreamException
     */
    public function updateMessagePartial(string $id, ?GeneratedModels\UpdateMessagePartialRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/messages/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateMessagePartialRequest();
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdateMessagePartialResponse::class);
    }
    /**
     * Executes message command action with given parameters
     * Sends events:
     * - message.new
     *
     * @param string $id
     * @param GeneratedModels\MessageActionRequest $requestData
     * @return StreamResponse<GeneratedModels\MessageActionResponse>
     * @throws StreamException
     */
    public function runMessageAction(string $id, GeneratedModels\MessageActionRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/messages/{id}/action';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\MessageActionResponse::class);
    }
    /**
     * Commits a pending message, which will make it visible in the channel
     * Sends events:
     * - message.new
     * - message.updated
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\MessageActionResponse>
     * @throws StreamException
     */
    public function commitMessage(string $id): StreamResponse {
        $path = '/api/v2/chat/messages/{id}/commit';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\MessageActionResponse::class);
    }
    /**
     * Updates message fields without storing in database, only sends update event
     * Sends events:
     * - message.updated
     *
     * @param string $id
     * @param ?GeneratedModels\UpdateMessagePartialRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateMessagePartialResponse>
     * @throws StreamException
     */
    public function ephemeralMessageUpdate(string $id, ?GeneratedModels\UpdateMessagePartialRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/messages/{id}/ephemeral';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateMessagePartialRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateMessagePartialResponse::class);
    }
    /**
     * Marks a message for the acting user, for example played when the user played a voice note. A mark is written once: a repeat returns created false and the stored mark, and nothing else happens. The message author's own mark is a no-op. A message the user deleted for themselves answers as a first write does, created true, without storing anything. A mark on a message whose author is shadow-banned is stored hidden: the marker keeps it, the author never sees it. Only members of channels whose type lists the mark type can mark, and only messages with a matching attachment; a thread reply is marked like any other message
     * Sends events:
     * - message.mark_added
     *
     * @param string $id
     * @param GeneratedModels\CreateMessageMarkRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateMessageMarkResponse>
     * @throws StreamException
     */
    public function createMessageMark(string $id, GeneratedModels\CreateMessageMarkRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/messages/{id}/marks';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateMessageMarkResponse::class);
    }
    /**
     * Lists the marks on a message one page at a time, newest first; the order cannot be changed. The message's mark_groups carry the count and the newest 100 markers per type, this endpoint lists every marker. Only the message author may list client-side; server-side, pass the author's user_id or no user_id. filter.type narrows the list to one mark type; without it every type the channel type lists is returned
     *
     * @param string $id
     * @param ?GeneratedModels\QueryMessageMarksRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryMessageMarksResponse>
     * @throws StreamException
     */
    public function queryMessageMarks(string $id, ?GeneratedModels\QueryMessageMarksRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/messages/{id}/marks/query';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryMessageMarksRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryMessageMarksResponse::class);
    }
    /**
     * Sends reaction to specified message
     * Sends events:
     * - reaction.new
     * - reaction.updated
     *
     * @param string $id
     * @param GeneratedModels\SendReactionRequest $requestData
     * @return StreamResponse<GeneratedModels\SendReactionResponse>
     * @throws StreamException
     */
    public function sendReaction(string $id, GeneratedModels\SendReactionRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/messages/{id}/reaction';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\SendReactionResponse::class);
    }
    /**
     * Removes user reaction from the message
     * Sends events:
     * - reaction.deleted
     *
     * @param string $id
     * @param string $type
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\DeleteReactionResponse>
     * @throws StreamException
     */
    public function deleteReaction(string $id, string $type, ?string $userID = null): StreamResponse {
        $path = '/api/v2/chat/messages/{id}/reaction/{type}';
        $path = str_replace('{id}', (string) $id, $path);
        $path = str_replace('{type}', (string) $type, $path);

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteReactionResponse::class);
    }
    /**
     * Returns list of reactions of specific message
     *
     * @param string $id
     * @param ?int $limit
     * @param ?int $offset
     * @return StreamResponse<GeneratedModels\GetReactionsResponse>
     * @throws StreamException
     */
    public function getReactions(string $id, ?int $limit = null, ?int $offset = null): StreamResponse {
        $path = '/api/v2/chat/messages/{id}/reactions';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        if ($offset !== null) {
            $queryParams['offset'] = $offset;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetReactionsResponse::class);
    }
    /**
     * Get reactions on a message
     *
     * @param string $id
     * @param ?GeneratedModels\QueryReactionsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryReactionsResponse>
     * @throws StreamException
     */
    public function queryReactions(string $id, ?GeneratedModels\QueryReactionsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/messages/{id}/reactions';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryReactionsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryReactionsResponse::class);
    }
    /**
     * Transcribes the voice recordings of a message that have no transcript yet. Transcription runs in the background: the attachment's voice_transcript field gets status pending, then the transcript, each arriving with message.updated. A recording that already has a transcript, or is already being transcribed, is not transcribed again. The response returns the message with its transcripts as the request left them
     * Sends events:
     * - message.updated
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\TranscribeMessageResponse>
     * @throws StreamException
     */
    public function transcribeMessage(string $id): StreamResponse {
        $path = '/api/v2/chat/messages/{id}/transcribe';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\TranscribeMessageResponse::class);
    }
    /**
     * Translates message to a given language using automated translation software
     * Sends events:
     * - message.updated
     *
     * @param string $id
     * @param GeneratedModels\TranslateMessageRequest $requestData
     * @return StreamResponse<GeneratedModels\TranslateMessageResponse>
     * @throws StreamException
     */
    public function translateMessage(string $id, GeneratedModels\TranslateMessageRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/messages/{id}/translate';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\TranslateMessageResponse::class);
    }
    /**
     * Undelete a message that was previously soft-deleted
     * Sends events:
     * - message.undeleted
     *
     * @param string $id
     * @param GeneratedModels\UndeleteMessageRequest $requestData
     * @return StreamResponse<GeneratedModels\UndeleteMessageResponse>
     * @throws StreamException
     */
    public function undeleteMessage(string $id, GeneratedModels\UndeleteMessageRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/messages/{id}/undelete';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UndeleteMessageResponse::class);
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
     * @param string $messageID
     * @param string $pollID
     * @param ?GeneratedModels\CastPollVoteRequest $requestData
     * @return StreamResponse<GeneratedModels\PollVoteResponse>
     * @throws StreamException
     */
    public function castPollVote(string $messageID, string $pollID, ?GeneratedModels\CastPollVoteRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/messages/{message_id}/polls/{poll_id}/vote';
        $path = str_replace('{message_id}', (string) $messageID, $path);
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
     * @param string $messageID
     * @param string $pollID
     * @param string $voteID
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\PollVoteResponse>
     * @throws StreamException
     */
    public function deletePollVote(string $messageID, string $pollID, string $voteID, ?string $userID = null): StreamResponse {
        $path = '/api/v2/chat/messages/{message_id}/polls/{poll_id}/vote/{vote_id}';
        $path = str_replace('{message_id}', (string) $messageID, $path);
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
     * Deletes a user's created reminder
     * Sends events:
     * - reminder.deleted
     *
     * @param string $messageID
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\DeleteReminderResponse>
     * @throws StreamException
     */
    public function deleteReminder(string $messageID, ?string $userID = null): StreamResponse {
        $path = '/api/v2/chat/messages/{message_id}/reminders';
        $path = str_replace('{message_id}', (string) $messageID, $path);

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteReminderResponse::class);
    }
    /**
     * Updates an existing reminder. remind_at and expires_at are both replaced on every call: omitting either one clears it
     * Sends events:
     * - reminder.updated
     *
     * @param string $messageID
     * @param ?GeneratedModels\UpdateReminderRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateReminderResponse>
     * @throws StreamException
     */
    public function updateReminder(string $messageID, ?GeneratedModels\UpdateReminderRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/messages/{message_id}/reminders';
        $path = str_replace('{message_id}', (string) $messageID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateReminderRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateReminderResponse::class);
    }
    /**
     * Creates a new reminder. An optional expires_at hides the reminder from every read once it passes and stops it counting against the per-user reminder cap
     * Sends events:
     * - reminder.created
     *
     * @param string $messageID
     * @param ?GeneratedModels\CreateReminderRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateReminderResponse>
     * @throws StreamException
     */
    public function createReminder(string $messageID, ?GeneratedModels\CreateReminderRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/messages/{message_id}/reminders';
        $path = str_replace('{message_id}', (string) $messageID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\CreateReminderRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateReminderResponse::class);
    }
    /**
     * Returns replies (thread) of the message
     *
     * @param string $parentID
     * @param ?int $limit
     * @param ?string $idGte
     * @param ?string $idGt
     * @param ?string $idLte
     * @param ?string $idLt
     * @param ?string $idAround
     * @param ?array $sort
     * @param ?array $memberCustomInclude
     * @return StreamResponse<GeneratedModels\GetRepliesResponse>
     * @throws StreamException
     */
    public function getReplies(string $parentID, ?int $limit = null, ?string $idGte = null, ?string $idGt = null, ?string $idLte = null, ?string $idLt = null, ?string $idAround = null, ?array $sort = null, ?array $memberCustomInclude = null): StreamResponse {
        $path = '/api/v2/chat/messages/{parent_id}/replies';
        $path = str_replace('{parent_id}', (string) $parentID, $path);

        $queryParams = [];
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        if ($idGte !== null) {
            $queryParams['id_gte'] = $idGte;
        }
        if ($idGt !== null) {
            $queryParams['id_gt'] = $idGt;
        }
        if ($idLte !== null) {
            $queryParams['id_lte'] = $idLte;
        }
        if ($idLt !== null) {
            $queryParams['id_lt'] = $idLt;
        }
        if ($idAround !== null) {
            $queryParams['id_around'] = $idAround;
        }
        if ($sort !== null) {
            $queryParams['sort'] = $sort;
        }
        if ($memberCustomInclude !== null) {
            $queryParams['member_custom_include'] = $memberCustomInclude;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetRepliesResponse::class);
    }
    /**
     * Find and filter message flags
     *
     * @param ?GeneratedModels\QueryMessageFlagsPayload $payload
     * @return StreamResponse<GeneratedModels\QueryMessageFlagsResponse>
     * @throws StreamException
     */
    public function queryMessageFlags(?GeneratedModels\QueryMessageFlagsPayload $payload = null): StreamResponse {
        $path = '/api/v2/chat/moderation/flags/message';

        $queryParams = [];
        if ($payload !== null) {
            try {
                $queryParams['payload'] = json_encode($payload, JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                throw new StreamException('Failed to encode query parameter "payload" to JSON: ' . $e->getMessage());
            }
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\QueryMessageFlagsResponse::class);
    }
    /**
     * Mutes channel for user
     * Sends events:
     * - channel.muted
     *
     * @param ?GeneratedModels\MuteChannelRequest $requestData
     * @return StreamResponse<GeneratedModels\MuteChannelResponse>
     * @throws StreamException
     */
    public function muteChannel(?GeneratedModels\MuteChannelRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/moderation/mute/channel';

        $queryParams = [];
        $requestData ??= new GeneratedModels\MuteChannelRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\MuteChannelResponse::class);
    }
    /**
     * Unmutes channel for user
     * Sends events:
     * - channel.unmuted
     *
     * @param ?GeneratedModels\UnmuteChannelRequest $requestData
     * @return StreamResponse<GeneratedModels\UnmuteResponse>
     * @throws StreamException
     */
    public function unmuteChannel(?GeneratedModels\UnmuteChannelRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/moderation/unmute/channel';

        $queryParams = [];
        $requestData ??= new GeneratedModels\UnmuteChannelRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UnmuteResponse::class);
    }
    /**
     * Get all predefined filters with optional sorting by created_at, updated_at, name, or operation
     *
     * @param ?bool $includeStats
     * @param ?array $sort
     * @return StreamResponse<GeneratedModels\QueryPredefinedFiltersResponse>
     * @throws StreamException
     */
    public function getPredefinedFilters(?bool $includeStats = null, ?array $sort = null): StreamResponse {
        $path = '/api/v2/chat/predefined_filters';

        $queryParams = [];
        if ($includeStats !== null) {
            $queryParams['include_stats'] = $includeStats;
        }
        if ($sort !== null) {
            $queryParams['sort'] = $sort;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\QueryPredefinedFiltersResponse::class);
    }
    /**
     * Create a predefined filter that can be used in Query endpoints
     *
     * @param GeneratedModels\CreatePredefinedFilterRequest $requestData
     * @return StreamResponse<GeneratedModels\CreatePredefinedFilterResponse>
     * @throws StreamException
     */
    public function createPredefinedFilter(GeneratedModels\CreatePredefinedFilterRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/predefined_filters';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreatePredefinedFilterResponse::class);
    }
    /**
     * Delete a predefined filter by name
     *
     * @param string $name
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deletePredefinedFilter(string $name): StreamResponse {
        $path = '/api/v2/chat/predefined_filters/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Get a predefined filter by name
     *
     * @param string $name
     * @return StreamResponse<GeneratedModels\GetPredefinedFilterResponse>
     * @throws StreamException
     */
    public function getPredefinedFilter(string $name): StreamResponse {
        $path = '/api/v2/chat/predefined_filters/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetPredefinedFilterResponse::class);
    }
    /**
     * Update a predefined filter by name
     *
     * @param string $name
     * @param GeneratedModels\UpdatePredefinedFilterRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdatePredefinedFilterResponse>
     * @throws StreamException
     */
    public function updatePredefinedFilter(string $name, GeneratedModels\UpdatePredefinedFilterRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/predefined_filters/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdatePredefinedFilterResponse::class);
    }
    /**
     * Find and filter channel scoped or global user bans
     *
     * @param ?GeneratedModels\QueryBannedUsersPayload $payload
     * @return StreamResponse<GeneratedModels\QueryBannedUsersResponse>
     * @throws StreamException
     */
    public function queryBannedUsers(?GeneratedModels\QueryBannedUsersPayload $payload = null): StreamResponse {
        $path = '/api/v2/chat/query_banned_users';

        $queryParams = [];
        if ($payload !== null) {
            try {
                $queryParams['payload'] = json_encode($payload, JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                throw new StreamException('Failed to encode query parameter "payload" to JSON: ' . $e->getMessage());
            }
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\QueryBannedUsersResponse::class);
    }
    /**
     * Find and filter future channel bans created by the authenticated user
     *
     * @param ?GeneratedModels\QueryFutureChannelBansPayload $payload
     * @return StreamResponse<GeneratedModels\QueryFutureChannelBansResponse>
     * @throws StreamException
     */
    public function queryFutureChannelBans(?GeneratedModels\QueryFutureChannelBansPayload $payload = null): StreamResponse {
        $path = '/api/v2/chat/query_future_channel_bans';

        $queryParams = [];
        if ($payload !== null) {
            try {
                $queryParams['payload'] = json_encode($payload, JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                throw new StreamException('Failed to encode query parameter "payload" to JSON: ' . $e->getMessage());
            }
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\QueryFutureChannelBansResponse::class);
    }
    /**
     * Queries reminders
     *
     * @param ?GeneratedModels\QueryRemindersRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryRemindersResponse>
     * @throws StreamException
     */
    public function queryReminders(?GeneratedModels\QueryRemindersRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/reminders/query';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryRemindersRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryRemindersResponse::class);
    }
    /**
     * Returns all retention policies configured for the app. The per-channel-type rules of the 'inactive-channels-by-type' policy are returned in 'channel_type_rules', and those of the 'old-messages-by-type' policy in 'old_messages_channel_type_rules', rather than in 'policies'. Server-side only.
     *
     * @return StreamResponse<GeneratedModels\GetRetentionPolicyResponse>
     * @throws StreamException
     */
    public function getRetentionPolicy(): StreamResponse {
        $path = '/api/v2/chat/retention_policy';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetRetentionPolicyResponse::class);
    }
    /**
     * Creates or updates a retention policy for the app. The 'inactive-channels-by-type' policy sets the 'max_age_hours' rule of the channel type given by 'channel_type', which overrides 'inactive-channels' for that type; the 'old-messages-by-type' policy does the same for 'old-messages'. Their response carries the saved rule in 'channel_type_rule'. Set 'skip_notification' (allowed only for 'inactive-channels-by-type' on channel_type 'agent') to suppress the admin warning email on initial automated default provisioning or an idempotent retry with the same max_age_hours. Server-side only.
     *
     * @param GeneratedModels\SetRetentionPolicyRequest $requestData
     * @return StreamResponse<GeneratedModels\SetRetentionPolicyResponse>
     * @throws StreamException
     */
    public function setRetentionPolicy(GeneratedModels\SetRetentionPolicyRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/retention_policy';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\SetRetentionPolicyResponse::class);
    }
    /**
     * Removes a retention policy for the app. For the 'inactive-channels-by-type' and 'old-messages-by-type' policies, 'channel_type' selects the rule to remove. Server-side only.
     *
     * @param GeneratedModels\DeleteRetentionPolicyRequest $requestData
     * @return StreamResponse<GeneratedModels\DeleteRetentionPolicyResponse>
     * @throws StreamException
     */
    public function deleteRetentionPolicy(GeneratedModels\DeleteRetentionPolicyRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/retention_policy/delete';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\DeleteRetentionPolicyResponse::class);
    }
    /**
     * Returns filtered and sorted retention cleanup run history for the app. Supports filter_conditions on 'policy' (possible values: 'old-messages', 'inactive-channels', 'inactive-channels@type:<channel type>', 'inactive-channels@blanket:<channel type>', 'old-messages@type:<channel type>', 'old-messages@blanket:<channel type>') and 'date' fields. Once the app has a per-channel-type rule, inactive-channels runs are recorded per channel type, under 'inactive-channels@type:<channel type>' for a type with its own rule and 'inactive-channels@blanket:<channel type>' for a type covered by the app-wide rule, and 'policy': 'inactive-channels' no longer matches new runs; filter with '$in' over the pass names of your channel types. Old-messages runs of an app with a per-channel-type message rule are recorded the same way, under 'old-messages@type:<channel type>' and 'old-messages@blanket:<channel type>'. Server-side only.
     *
     * @param ?GeneratedModels\GetRetentionPolicyRunsRequest $requestData
     * @return StreamResponse<GeneratedModels\GetRetentionPolicyRunsResponse>
     * @throws StreamException
     */
    public function getRetentionPolicyRuns(?GeneratedModels\GetRetentionPolicyRunsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/retention_policy/runs';

        $queryParams = [];
        $requestData ??= new GeneratedModels\GetRetentionPolicyRunsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\GetRetentionPolicyRunsResponse::class);
    }
    /**
     * Lists the scheduled messages of one user across channels: pending ones first, then failed ones, each by scheduled_at. Client-side requests return the caller's own; server-side requests require user_id
     *
     * @param ?GeneratedModels\QueryScheduledMessagesRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryScheduledMessagesResponse>
     * @throws StreamException
     */
    public function queryScheduledMessages(?GeneratedModels\QueryScheduledMessagesRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/scheduled_messages/query';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryScheduledMessagesRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryScheduledMessagesResponse::class);
    }
    /**
     * Cancels a scheduled message so it is never sent, or removes a failed one. Returns 409 while the message is being sent. Returns 400 scheduled_message_already_sent (code 123) when the message was already sent and 400 scheduled_message_canceled (code 124) when it was deleted
     * Sends events:
     * - scheduled_message.deleted
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\DeleteScheduledMessageResponse>
     * @throws StreamException
     */
    public function deleteScheduledMessage(string $id): StreamResponse {
        $path = '/api/v2/chat/scheduled_messages/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteScheduledMessageResponse::class);
    }
    /**
     * Replaces the message and/or the send time of a scheduled message. The scheduling checks run again, and the message is then sent, under the caller's auth mode. A request that changes only scheduled_at keeps the auth mode the message was scheduled with. Returns 409 while the message is being sent. Returns 400 scheduled_message_already_sent (code 123) when the message was already sent and 400 scheduled_message_canceled (code 124) when it was deleted
     * Sends events:
     * - scheduled_message.updated
     *
     * @param string $id
     * @param ?GeneratedModels\UpdateScheduledMessageRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateScheduledMessageResponse>
     * @throws StreamException
     */
    public function updateScheduledMessage(string $id, ?GeneratedModels\UpdateScheduledMessageRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/scheduled_messages/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateScheduledMessageRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateScheduledMessageResponse::class);
    }
    /**
     * Moves the send time of a scheduled message to now and queues the send. Every send check runs when it is sent. Returns 409 while the message is being sent. Returns 400 scheduled_message_already_sent (code 123) when the message was already sent and 400 scheduled_message_canceled (code 124) when it was deleted
     * Sends events:
     * - scheduled_message.updated
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\SendScheduledMessageNowResponse>
     * @throws StreamException
     */
    public function sendScheduledMessageNow(string $id): StreamResponse {
        $path = '/api/v2/chat/scheduled_messages/{id}/send_now';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\SendScheduledMessageNowResponse::class);
    }
    /**
     * Search messages across channels
     *
     * @param ?GeneratedModels\SearchPayload $payload
     * @return StreamResponse<GeneratedModels\SearchResponse>
     * @throws StreamException
     */
    public function search(?GeneratedModels\SearchPayload $payload = null): StreamResponse {
        $path = '/api/v2/chat/search';

        $queryParams = [];
        if ($payload !== null) {
            try {
                $queryParams['payload'] = json_encode($payload, JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                throw new StreamException('Failed to encode query parameter "payload" to JSON: ' . $e->getMessage());
            }
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\SearchResponse::class);
    }
    /**
     * Runs one free-text query across messages, users and channels and returns one envelope with a section per requested entity. The server picks the match operator, sort and scope for every section: messages are matched as full text in the channels the caller can read, users by name prefix, and channels by name prefix (and member name prefix with `channels_match_member_names`) among the channels the caller is a member of. Each section carries its own opaque `next` cursor when more results exist; a section that fails is reported in its `error` field while the other sections return normally.
     *
     * @param ?GeneratedModels\SearchAllRequest $requestData
     * @return StreamResponse<GeneratedModels\SearchAllResponse>
     * @throws StreamException
     */
    public function searchAll(?GeneratedModels\SearchAllRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/search/all';

        $queryParams = [];
        $requestData ??= new GeneratedModels\SearchAllRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\SearchAllResponse::class);
    }
    /**
     * Create a segment
     *
     * @param GeneratedModels\CreateSegmentRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateSegmentResponse>
     * @throws StreamException
     */
    public function createSegment(GeneratedModels\CreateSegmentRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/segments';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateSegmentResponse::class);
    }
    /**
     * Query segments
     *
     * @param GeneratedModels\QuerySegmentsRequest $requestData
     * @return StreamResponse<GeneratedModels\QuerySegmentsResponse>
     * @throws StreamException
     */
    public function querySegments(GeneratedModels\QuerySegmentsRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/segments/query';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QuerySegmentsResponse::class);
    }
    /**
     * Delete a segment
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deleteSegment(string $id): StreamResponse {
        $path = '/api/v2/chat/segments/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Get segment
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\GetSegmentResponse>
     * @throws StreamException
     */
    public function getSegment(string $id): StreamResponse {
        $path = '/api/v2/chat/segments/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetSegmentResponse::class);
    }
    /**
     * Update an existing segment
     *
     * @param string $id
     * @param ?GeneratedModels\UpdateSegmentRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateSegmentResponse>
     * @throws StreamException
     */
    public function updateSegment(string $id, ?GeneratedModels\UpdateSegmentRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/segments/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateSegmentRequest();
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdateSegmentResponse::class);
    }
    /**
     * Add targets to a segment
     *
     * @param string $id
     * @param GeneratedModels\AddSegmentTargetsRequest $requestData
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function addSegmentTargets(string $id, GeneratedModels\AddSegmentTargetsRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/segments/{id}/addtargets';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Delete targets from a segment
     *
     * @param string $id
     * @param GeneratedModels\DeleteSegmentTargetsRequest $requestData
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deleteSegmentTargets(string $id, GeneratedModels\DeleteSegmentTargetsRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/segments/{id}/deletetargets';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Check whether a target exists in a segment. Returns 200 if the target exists, 404 otherwise
     *
     * @param string $id
     * @param string $targetID
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function segmentTargetExists(string $id, string $targetID): StreamResponse {
        $path = '/api/v2/chat/segments/{id}/target/{target_id}';
        $path = str_replace('{id}', (string) $id, $path);
        $path = str_replace('{target_id}', (string) $targetID, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Query segment targets
     *
     * @param string $id
     * @param ?GeneratedModels\QuerySegmentTargetsRequest $requestData
     * @return StreamResponse<GeneratedModels\QuerySegmentTargetsResponse>
     * @throws StreamException
     */
    public function querySegmentTargets(string $id, ?GeneratedModels\QuerySegmentTargetsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/segments/{id}/targets/query';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\QuerySegmentTargetsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QuerySegmentTargetsResponse::class);
    }
    /**
     * Retrieve team-level usage statistics from the warehouse database.
     * Returns all 16 metrics grouped by team with cursor-based pagination.
     * **Date Range Options (mutually exclusive):**
     * - Use 'month' parameter (YYYY-MM format) for monthly aggregated values
     * - Use 'start_date'/'end_date' parameters (YYYY-MM-DD format) for daily breakdown
     * - If neither provided, defaults to current month (monthly mode)
     * **Team Filter:**
     * - Use 'team' to return a single team's stats (empty string selects users not assigned to any team)
     * - Mutually exclusive with the 'next' pagination cursor
     * This endpoint is server-side only.
     *
     * @param ?GeneratedModels\QueryTeamUsageStatsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryTeamUsageStatsResponse>
     * @throws StreamException
     */
    public function queryTeamUsageStats(?GeneratedModels\QueryTeamUsageStatsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/stats/team_usage';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryTeamUsageStatsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryTeamUsageStatsResponse::class);
    }
    /**
     * Returns the list of threads for specific user
     *
     * @param ?GeneratedModels\QueryThreadsRequest $requestData
     * @return StreamResponse<GeneratedModels\QueryThreadsResponse>
     * @throws StreamException
     */
    public function queryThreads(?GeneratedModels\QueryThreadsRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/threads';

        $queryParams = [];
        $requestData ??= new GeneratedModels\QueryThreadsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryThreadsResponse::class);
    }
    /**
     * Return a specific thread
     *
     * @param string $messageID
     * @param ?int $replyLimit
     * @param ?int $participantLimit
     * @param ?int $memberLimit
     * @return StreamResponse<GeneratedModels\GetThreadResponse>
     * @throws StreamException
     */
    public function getThread(string $messageID, ?int $replyLimit = null, ?int $participantLimit = null, ?int $memberLimit = null): StreamResponse {
        $path = '/api/v2/chat/threads/{message_id}';
        $path = str_replace('{message_id}', (string) $messageID, $path);

        $queryParams = [];
        if ($replyLimit !== null) {
            $queryParams['reply_limit'] = $replyLimit;
        }
        if ($participantLimit !== null) {
            $queryParams['participant_limit'] = $participantLimit;
        }
        if ($memberLimit !== null) {
            $queryParams['member_limit'] = $memberLimit;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetThreadResponse::class);
    }
    /**
     * Updates certain fields of the thread
     * Sends events:
     * - thread.updated
     *
     * @param string $messageID
     * @param ?GeneratedModels\UpdateThreadPartialRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateThreadPartialResponse>
     * @throws StreamException
     */
    public function updateThreadPartial(string $messageID, ?GeneratedModels\UpdateThreadPartialRequest $requestData = null): StreamResponse {
        $path = '/api/v2/chat/threads/{message_id}';
        $path = str_replace('{message_id}', (string) $messageID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateThreadPartialRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateThreadPartialResponse::class);
    }
    /**
     * Fetch unread counts for a single user
     *
     * @param ?string $userID
     * @param ?bool $includeLargeChannels
     * @return StreamResponse<GeneratedModels\WrappedUnreadCountsResponse>
     * @throws StreamException
     */
    public function unreadCounts(?string $userID = null, ?bool $includeLargeChannels = null): StreamResponse {
        $path = '/api/v2/chat/unread';

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        if ($includeLargeChannels !== null) {
            $queryParams['include_large_channels'] = $includeLargeChannels;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\WrappedUnreadCountsResponse::class);
    }
    /**
     * Fetch unread counts in batch for multiple users in one call
     *
     * @param GeneratedModels\UnreadCountsBatchRequest $requestData
     * @return StreamResponse<GeneratedModels\UnreadCountsBatchResponse>
     * @throws StreamException
     */
    public function unreadCountsBatch(GeneratedModels\UnreadCountsBatchRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/unread_batch';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UnreadCountsBatchResponse::class);
    }
    /**
     * Sends a custom event to a user
     * Sends events:
     * - *
     *
     * @param string $userID
     * @param GeneratedModels\SendUserCustomEventRequest $requestData
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function sendUserCustomEvent(string $userID, GeneratedModels\SendUserCustomEventRequest $requestData): StreamResponse {
        $path = '/api/v2/chat/users/{user_id}/event';
        $path = str_replace('{user_id}', (string) $userID, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
}
