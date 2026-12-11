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
trait CommonTrait
{
    /**
     * This Method returns the application settings
     *
     * @return StreamResponse<GeneratedModels\GetApplicationResponse>
     * @throws StreamException
     */
    public function getApp(): StreamResponse {
        $path = '/api/v2/app';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetApplicationResponse::class);
    }
    /**
     * This Method updates one or more application settings
     *
     * @param ?GeneratedModels\UpdateAppRequest $requestData
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function updateApp(?GeneratedModels\UpdateAppRequest $requestData = null): StreamResponse {
        $path = '/api/v2/app';

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateAppRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Returns all available block lists
     *
     * @param ?string $team
     * @param ?string $cursor
     * @param ?int $limit
     * @return StreamResponse<GeneratedModels\ListBlockListResponse>
     * @throws StreamException
     */
    public function listBlockLists(?string $team = null, ?string $cursor = null, ?int $limit = null): StreamResponse {
        $path = '/api/v2/blocklists';

        $queryParams = [];
        if ($team !== null) {
            $queryParams['team'] = $team;
        }
        if ($cursor !== null) {
            $queryParams['cursor'] = $cursor;
        }
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListBlockListResponse::class);
    }
    /**
     * Creates a new application blocklist, once created the blocklist can be used by any channel type
     *
     * @param GeneratedModels\CreateBlockListRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateBlockListResponse>
     * @throws StreamException
     */
    public function createBlockList(GeneratedModels\CreateBlockListRequest $requestData): StreamResponse {
        $path = '/api/v2/blocklists';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateBlockListResponse::class);
    }
    /**
     * Enqueues an asynchronous bulk import of items into an existing blocklist.
     * Returns a task ID that can be polled via GET /tasks/{id} to observe progress.
     * AddItems is idempotent: items already present are skipped without error.
     * For lists exceeding the HTTP request-body cap, issue repeated import calls each
     * carrying a bounded slice of items — the task result accumulates correctly.
     *
     * @param string $id
     * @param GeneratedModels\ImportBlockListRequest $requestData
     * @return StreamResponse<GeneratedModels\ImportBlockListResponse>
     * @throws StreamException
     */
    public function importBlockList(string $id, GeneratedModels\ImportBlockListRequest $requestData): StreamResponse {
        $path = '/api/v2/blocklists/{id}/import';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ImportBlockListResponse::class);
    }
    /**
     * Deletes previously created application blocklist
     *
     * @param string $name
     * @param ?string $team
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deleteBlockList(string $name, ?string $team = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/blocklists/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        if ($team !== null) {
            $queryParams['team'] = $team;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Returns block list by given name
     *
     * @param string $name
     * @param ?string $team
     * @return StreamResponse<GeneratedModels\GetBlockListResponse>
     * @throws StreamException
     */
    public function getBlockList(string $name, ?string $team = null): StreamResponse {
        $path = '/api/v2/blocklists/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        if ($team !== null) {
            $queryParams['team'] = $team;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetBlockListResponse::class);
    }
    /**
     * Updates contents of the block list
     *
     * @param string $name
     * @param ?GeneratedModels\UpdateBlockListRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateBlockListResponse>
     * @throws StreamException
     */
    public function updateBlockList(string $name, ?GeneratedModels\UpdateBlockListRequest $requestData = null): StreamResponse {
        $path = '/api/v2/blocklists/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateBlockListRequest();
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdateBlockListResponse::class);
    }
    /**
     * Validates that Stream can publish to a customer-owned GCP Pub/Sub topic
     *
     * @param ?GeneratedModels\CheckGCPPubSubRequest $requestData
     * @return StreamResponse<GeneratedModels\CheckGCPPubSubResponse>
     * @throws StreamException
     */
    public function checkGCPPubSub(?GeneratedModels\CheckGCPPubSubRequest $requestData = null): StreamResponse {
        $path = '/api/v2/check_gcp_pubsub';

        $queryParams = [];
        $requestData ??= new GeneratedModels\CheckGCPPubSubRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CheckGCPPubSubResponse::class);
    }
    /**
     * Sends a test message via push, this is a test endpoint to verify your push settings
     *
     * @param ?GeneratedModels\CheckPushRequest $requestData
     * @return StreamResponse<GeneratedModels\CheckPushResponse>
     * @throws StreamException
     */
    public function checkPush(?GeneratedModels\CheckPushRequest $requestData = null): StreamResponse {
        $path = '/api/v2/check_push';

        $queryParams = [];
        $requestData ??= new GeneratedModels\CheckPushRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CheckPushResponse::class);
    }
    /**
     * Validates Amazon SNS configuration
     *
     * @param ?GeneratedModels\CheckSNSRequest $requestData
     * @return StreamResponse<GeneratedModels\CheckSNSResponse>
     * @throws StreamException
     */
    public function checkSNS(?GeneratedModels\CheckSNSRequest $requestData = null): StreamResponse {
        $path = '/api/v2/check_sns';

        $queryParams = [];
        $requestData ??= new GeneratedModels\CheckSNSRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CheckSNSResponse::class);
    }
    /**
     * Validates Amazon SQS credentials
     *
     * @param ?GeneratedModels\CheckSQSRequest $requestData
     * @return StreamResponse<GeneratedModels\CheckSQSResponse>
     * @throws StreamException
     */
    public function checkSQS(?GeneratedModels\CheckSQSRequest $requestData = null): StreamResponse {
        $path = '/api/v2/check_sqs';

        $queryParams = [];
        $requestData ??= new GeneratedModels\CheckSQSRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CheckSQSResponse::class);
    }
    /**
     * Deletes one device
     *
     * @param string $id
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deleteDevice(string $id, ?string $userID = null): StreamResponse {
        $path = '/api/v2/devices';

        $queryParams = [];
        if ($id !== null) {
            $queryParams['id'] = $id;
        }
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Returns all available devices
     *
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\ListDevicesResponse>
     * @throws StreamException
     */
    public function listDevices(?string $userID = null): StreamResponse {
        $path = '/api/v2/devices';

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListDevicesResponse::class);
    }
    /**
     * Adds a new device to a user, if the same device already exists the call will have no effect
     *
     * @param GeneratedModels\CreateDeviceRequest $requestData
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function createDevice(GeneratedModels\CreateDeviceRequest $requestData): StreamResponse {
        $path = '/api/v2/devices';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Exports user profile, reactions and messages for list of given users
     *
     * @param GeneratedModels\ExportUsersRequest $requestData
     * @return StreamResponse<GeneratedModels\ExportUsersResponse>
     * @throws StreamException
     */
    public function exportUsers(GeneratedModels\ExportUsersRequest $requestData): StreamResponse {
        $path = '/api/v2/export/users';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ExportUsersResponse::class);
    }
    /**
     * Lists external storage
     *
     * @return StreamResponse<GeneratedModels\ListExternalStorageResponse>
     * @throws StreamException
     */
    public function listExternalStorage(): StreamResponse {
        $path = '/api/v2/external_storage';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListExternalStorageResponse::class);
    }
    /**
     * Creates new external storage
     *
     * @param GeneratedModels\CreateExternalStorageRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateExternalStorageResponse>
     * @throws StreamException
     */
    public function createExternalStorage(GeneratedModels\CreateExternalStorageRequest $requestData): StreamResponse {
        $path = '/api/v2/external_storage';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateExternalStorageResponse::class);
    }
    /**
     * Deletes external storage
     *
     * @param string $name
     * @return StreamResponse<GeneratedModels\DeleteExternalStorageResponse>
     * @throws StreamException
     */
    public function deleteExternalStorage(string $name): StreamResponse {
        $path = '/api/v2/external_storage/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteExternalStorageResponse::class);
    }
    /**
     *
     * @param string $name
     * @param GeneratedModels\UpdateExternalStorageRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateExternalStorageResponse>
     * @throws StreamException
     */
    public function updateExternalStorage(string $name, GeneratedModels\UpdateExternalStorageRequest $requestData): StreamResponse {
        $path = '/api/v2/external_storage/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdateExternalStorageResponse::class);
    }
    /**
     *
     * @param string $name
     * @return StreamResponse<GeneratedModels\CheckExternalStorageResponse>
     * @throws StreamException
     */
    public function checkExternalStorage(string $name): StreamResponse {
        $path = '/api/v2/external_storage/{name}/check';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\CheckExternalStorageResponse::class);
    }
    /**
     *
     * @param GeneratedModels\CreateGuestRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateGuestResponse>
     * @throws StreamException
     */
    public function createGuest(GeneratedModels\CreateGuestRequest $requestData): StreamResponse {
        $path = '/api/v2/guest';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateGuestResponse::class);
    }
    /**
     * Renews a guest access token (accepted up to 7 days past expiry when sent in the JSON `token` body field) for the same guest user id
     *
     * @param ?GeneratedModels\RefreshGuestRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateGuestResponse>
     * @throws StreamException
     */
    public function refreshGuest(?GeneratedModels\RefreshGuestRequest $requestData = null): StreamResponse {
        $path = '/api/v2/guest/refresh';

        $queryParams = [];
        $requestData ??= new GeneratedModels\RefreshGuestRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateGuestResponse::class);
    }
    /**
     *
     * @param ?array $product
     * @return StreamResponse<GeneratedModels\GetHookEventsResponse>
     * @throws StreamException
     */
    public function getHookEvents(?array $product = null): StreamResponse {
        $path = '/api/v2/hook/events';

        $queryParams = [];
        if ($product !== null) {
            $queryParams['product'] = $product;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetHookEventsResponse::class);
    }
    /**
     * Creates a new import URL
     *
     * @param ?GeneratedModels\CreateImportURLRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateImportURLResponse>
     * @throws StreamException
     */
    public function createImportURL(?GeneratedModels\CreateImportURLRequest $requestData = null): StreamResponse {
        $path = '/api/v2/import_urls';

        $queryParams = [];
        $requestData ??= new GeneratedModels\CreateImportURLRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateImportURLResponse::class);
    }
    /**
     * Gets an import
     *
     * @param ?int $limit
     * @param ?int $offset
     * @return StreamResponse<GeneratedModels\ListImportsResponse>
     * @throws StreamException
     */
    public function listImports(?int $limit = null, ?int $offset = null): StreamResponse {
        $path = '/api/v2/imports';

        $queryParams = [];
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        if ($offset !== null) {
            $queryParams['offset'] = $offset;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListImportsResponse::class);
    }
    /**
     * Creates a new import
     *
     * @param GeneratedModels\CreateImportRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateImportResponse>
     * @throws StreamException
     */
    public function createImport(GeneratedModels\CreateImportRequest $requestData): StreamResponse {
        $path = '/api/v2/imports';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateImportResponse::class);
    }
    /**
     * Lists all import v2 tasks for the app
     *
     * @param ?int $state
     * @return StreamResponse<GeneratedModels\ListImportV2TasksResponse>
     * @throws StreamException
     */
    public function listImportV2Tasks(?int $state = null): StreamResponse {
        $path = '/api/v2/imports/v2';

        $queryParams = [];
        if ($state !== null) {
            $queryParams['state'] = $state;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListImportV2TasksResponse::class);
    }
    /**
     * Creates a new import v2 task
     *
     * @param GeneratedModels\CreateImportV2TaskRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateImportV2TaskResponse>
     * @throws StreamException
     */
    public function createImportV2Task(GeneratedModels\CreateImportV2TaskRequest $requestData): StreamResponse {
        $path = '/api/v2/imports/v2';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateImportV2TaskResponse::class);
    }
    /**
     * Removes the external storage configuration for the app. Idempotent: succeeds even if no configuration exists.
     *
     * @return StreamResponse<GeneratedModels\DeleteExternalStorageResponse>
     * @throws StreamException
     */
    public function deleteImporterExternalStorage(): StreamResponse {
        $path = '/api/v2/imports/v2/external-storage';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteExternalStorageResponse::class);
    }
    /**
     * Returns the current external storage configuration for the app. Returns 404 if no configuration exists.
     *
     * @return StreamResponse<GeneratedModels\GetExternalStorageResponse>
     * @throws StreamException
     */
    public function getImporterExternalStorage(): StreamResponse {
        $path = '/api/v2/imports/v2/external-storage';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetExternalStorageResponse::class);
    }
    /**
     * Creates or updates the external storage configuration for the app. Supports AWS S3 (via cross-account IAM role assumption) and GCS (via service-account JSON credentials).
     *
     * @param GeneratedModels\UpsertExternalStorageRequest $requestData
     * @return StreamResponse<GeneratedModels\UpsertExternalStorageResponse>
     * @throws StreamException
     */
    public function upsertImporterExternalStorage(GeneratedModels\UpsertExternalStorageRequest $requestData): StreamResponse {
        $path = '/api/v2/imports/v2/external-storage';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpsertExternalStorageResponse::class);
    }
    /**
     * Validates the configured external storage. For AWS S3, performs a live STS AssumeRole and S3 ListObjectsV2 check. For GCS, performs a live bucket listing check using the configured service-account credentials.
     *
     * @return StreamResponse<GeneratedModels\ValidateExternalStorageResponse>
     * @throws StreamException
     */
    public function validateImporterExternalStorage(): StreamResponse {
        $path = '/api/v2/imports/v2/external-storage/validate';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ValidateExternalStorageResponse::class);
    }
    /**
     * Deletes an import v2 task. Can only delete tasks in queued state.
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\DeleteImportV2TaskResponse>
     * @throws StreamException
     */
    public function deleteImportV2Task(string $id): StreamResponse {
        $path = '/api/v2/imports/v2/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\DeleteImportV2TaskResponse::class);
    }
    /**
     * Gets a single import v2 task by ID
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\GetImportV2TaskResponse>
     * @throws StreamException
     */
    public function getImportV2Task(string $id): StreamResponse {
        $path = '/api/v2/imports/v2/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetImportV2TaskResponse::class);
    }
    /**
     * Requests a controlled stop of an import v2 task. Allowed only for tasks in queued or processing state; a processing import stops cleanly on its next progress tick.
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\CancelImportV2TaskResponse>
     * @throws StreamException
     */
    public function cancelImportV2Task(string $id): StreamResponse {
        $path = '/api/v2/imports/v2/{id}/cancel';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CancelImportV2TaskResponse::class);
    }
    /**
     * Gets an import
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\GetImportResponse>
     * @throws StreamException
     */
    public function getImport(string $id): StreamResponse {
        $path = '/api/v2/imports/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetImportResponse::class);
    }
    /**
     * Get an OpenGraph attachment for a link
     *
     * @param string $url
     * @return StreamResponse<GeneratedModels\GetOGResponse>
     * @throws StreamException
     */
    public function getOG(string $url): StreamResponse {
        $path = '/api/v2/og';

        $queryParams = [];
        if ($url !== null) {
            $queryParams['url'] = $url;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetOGResponse::class);
    }
    /**
     * Lists all available permissions
     *
     * @return StreamResponse<GeneratedModels\ListPermissionsResponse>
     * @throws StreamException
     */
    public function listPermissions(): StreamResponse {
        $path = '/api/v2/permissions';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListPermissionsResponse::class);
    }
    /**
     * Creates permission
     *
     * @param GeneratedModels\CreatePermissionRequest $requestData
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function createPermission(GeneratedModels\CreatePermissionRequest $requestData): StreamResponse {
        $path = '/api/v2/permissions';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Deletes custom permission
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deletePermission(string $id): StreamResponse {
        $path = '/api/v2/permissions/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Gets custom permission
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\GetCustomPermissionResponse>
     * @throws StreamException
     */
    public function getPermission(string $id): StreamResponse {
        $path = '/api/v2/permissions/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetCustomPermissionResponse::class);
    }
    /**
     * Updates custom permission
     *
     * @param string $id
     * @param GeneratedModels\PermissionRequest $requestData
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function updatePermission(string $id, GeneratedModels\PermissionRequest $requestData): StreamResponse {
        $path = '/api/v2/permissions/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Creates a new poll
     *
     * @param GeneratedModels\CreatePollRequest $requestData
     * @return StreamResponse<GeneratedModels\PollResponse>
     * @throws StreamException
     */
    public function createPoll(GeneratedModels\CreatePollRequest $requestData): StreamResponse {
        $path = '/api/v2/polls';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\PollResponse::class);
    }
    /**
     * Updates a poll
     * Sends events:
     * - feeds.poll.closed
     * - feeds.poll.updated
     * - poll.closed
     * - poll.updated
     *
     * @param GeneratedModels\UpdatePollRequest $requestData
     * @return StreamResponse<GeneratedModels\PollResponse>
     * @throws StreamException
     */
    public function updatePoll(GeneratedModels\UpdatePollRequest $requestData): StreamResponse {
        $path = '/api/v2/polls';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\PollResponse::class);
    }
    /**
     * Queries polls
     *
     * @param ?GeneratedModels\QueryPollsRequest $requestData
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\QueryPollsResponse>
     * @throws StreamException
     */
    public function queryPolls(?GeneratedModels\QueryPollsRequest $requestData = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/polls/query';

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData ??= new GeneratedModels\QueryPollsRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\QueryPollsResponse::class);
    }
    /**
     * Deletes a poll
     * Sends events:
     * - feeds.poll.deleted
     * - poll.deleted
     *
     * @param string $pollID
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deletePoll(string $pollID, ?string $userID = null): StreamResponse {
        $path = '/api/v2/polls/{poll_id}';
        $path = str_replace('{poll_id}', (string) $pollID, $path);

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Retrieves a poll
     *
     * @param string $pollID
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\PollResponse>
     * @throws StreamException
     */
    public function getPoll(string $pollID, ?string $userID = null): StreamResponse {
        $path = '/api/v2/polls/{poll_id}';
        $path = str_replace('{poll_id}', (string) $pollID, $path);

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\PollResponse::class);
    }
    /**
     * Updates a poll partially
     * Sends events:
     * - feeds.poll.closed
     * - feeds.poll.updated
     * - poll.closed
     * - poll.updated
     *
     * @param string $pollID
     * @param ?GeneratedModels\UpdatePollPartialRequest $requestData
     * @return StreamResponse<GeneratedModels\PollResponse>
     * @throws StreamException
     */
    public function updatePollPartial(string $pollID, ?GeneratedModels\UpdatePollPartialRequest $requestData = null): StreamResponse {
        $path = '/api/v2/polls/{poll_id}';
        $path = str_replace('{poll_id}', (string) $pollID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdatePollPartialRequest();
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\PollResponse::class);
    }
    /**
     * Creates a poll option
     * Sends events:
     * - feeds.poll.updated
     * - poll.updated
     *
     * @param string $pollID
     * @param GeneratedModels\CreatePollOptionRequest $requestData
     * @return StreamResponse<GeneratedModels\PollOptionResponse>
     * @throws StreamException
     */
    public function createPollOption(string $pollID, GeneratedModels\CreatePollOptionRequest $requestData): StreamResponse {
        $path = '/api/v2/polls/{poll_id}/options';
        $path = str_replace('{poll_id}', (string) $pollID, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\PollOptionResponse::class);
    }
    /**
     * Updates a poll option
     * Sends events:
     * - feeds.poll.updated
     * - poll.updated
     *
     * @param string $pollID
     * @param GeneratedModels\UpdatePollOptionRequest $requestData
     * @return StreamResponse<GeneratedModels\PollOptionResponse>
     * @throws StreamException
     */
    public function updatePollOption(string $pollID, GeneratedModels\UpdatePollOptionRequest $requestData): StreamResponse {
        $path = '/api/v2/polls/{poll_id}/options';
        $path = str_replace('{poll_id}', (string) $pollID, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\PollOptionResponse::class);
    }
    /**
     * Deletes a poll option
     * Sends events:
     * - feeds.poll.updated
     * - poll.updated
     *
     * @param string $pollID
     * @param string $optionID
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deletePollOption(string $pollID, string $optionID, ?string $userID = null): StreamResponse {
        $path = '/api/v2/polls/{poll_id}/options/{option_id}';
        $path = str_replace('{poll_id}', (string) $pollID, $path);
        $path = str_replace('{option_id}', (string) $optionID, $path);

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Retrieves a poll option
     *
     * @param string $pollID
     * @param string $optionID
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\PollOptionResponse>
     * @throws StreamException
     */
    public function getPollOption(string $pollID, string $optionID, ?string $userID = null): StreamResponse {
        $path = '/api/v2/polls/{poll_id}/options/{option_id}';
        $path = str_replace('{poll_id}', (string) $pollID, $path);
        $path = str_replace('{option_id}', (string) $optionID, $path);

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\PollOptionResponse::class);
    }
    /**
     * Queries votes
     *
     * @param string $pollID
     * @param ?GeneratedModels\QueryPollVotesRequest $requestData
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\PollVotesResponse>
     * @throws StreamException
     */
    public function queryPollVotes(string $pollID, ?GeneratedModels\QueryPollVotesRequest $requestData = null, ?string $userID = null): StreamResponse {
        $path = '/api/v2/polls/{poll_id}/votes';
        $path = str_replace('{poll_id}', (string) $pollID, $path);

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData ??= new GeneratedModels\QueryPollVotesRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\PollVotesResponse::class);
    }
    /**
     * Upserts the push preferences for a user and or channel member. Set to all, mentions or none
     *
     * @param GeneratedModels\UpsertPushPreferencesRequest $requestData
     * @return StreamResponse<GeneratedModels\UpsertPushPreferencesResponse>
     * @throws StreamException
     */
    public function updatePushNotificationPreferences(GeneratedModels\UpsertPushPreferencesRequest $requestData): StreamResponse {
        $path = '/api/v2/push_preferences';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UpsertPushPreferencesResponse::class);
    }
    /**
     * List details of all push providers.
     *
     * @return StreamResponse<GeneratedModels\ListPushProvidersResponse>
     * @throws StreamException
     */
    public function listPushProviders(): StreamResponse {
        $path = '/api/v2/push_providers';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListPushProvidersResponse::class);
    }
    /**
     * Upsert a push provider for v2 with multi bundle/package support
     *
     * @param ?GeneratedModels\UpsertPushProviderRequest $requestData
     * @return StreamResponse<GeneratedModels\UpsertPushProviderResponse>
     * @throws StreamException
     */
    public function upsertPushProvider(?GeneratedModels\UpsertPushProviderRequest $requestData = null): StreamResponse {
        $path = '/api/v2/push_providers';

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpsertPushProviderRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UpsertPushProviderResponse::class);
    }
    /**
     * Delete a push provider from v2 with multi bundle/package support. v1 isn't supported in this endpoint
     *
     * @param string $type
     * @param string $name
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deletePushProvider(string $type, string $name): StreamResponse {
        $path = '/api/v2/push_providers/{type}/{name}';
        $path = str_replace('{type}', (string) $type, $path);
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Retrieve push notification templates for Chat.
     *
     * @param string $pushProviderType
     * @param ?string $pushProviderName
     * @return StreamResponse<GeneratedModels\GetPushTemplatesResponse>
     * @throws StreamException
     */
    public function getPushTemplates(string $pushProviderType, ?string $pushProviderName = null): StreamResponse {
        $path = '/api/v2/push_templates';

        $queryParams = [];
        if ($pushProviderType !== null) {
            $queryParams['push_provider_type'] = $pushProviderType;
        }
        if ($pushProviderName !== null) {
            $queryParams['push_provider_name'] = $pushProviderName;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetPushTemplatesResponse::class);
    }
    /**
     * Create or update a push notification template for a specific event type and push provider
     *
     * @param GeneratedModels\UpsertPushTemplateRequest $requestData
     * @return StreamResponse<GeneratedModels\UpsertPushTemplateResponse>
     * @throws StreamException
     */
    public function upsertPushTemplate(GeneratedModels\UpsertPushTemplateRequest $requestData): StreamResponse {
        $path = '/api/v2/push_templates';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UpsertPushTemplateResponse::class);
    }
    /**
     * Get rate limits usage and quotas, and the query budget status of budgeted endpoints
     *
     * @param ?bool $serverSide
     * @param ?bool $android
     * @param ?bool $ios
     * @param ?bool $web
     * @param ?bool $unity
     * @param ?bool $unityDesktop
     * @param ?bool $unityConsole
     * @param ?string $endpoints
     * @return StreamResponse<GeneratedModels\GetRateLimitsResponse>
     * @throws StreamException
     */
    public function getRateLimits(?bool $serverSide = null, ?bool $android = null, ?bool $ios = null, ?bool $web = null, ?bool $unity = null, ?bool $unityDesktop = null, ?bool $unityConsole = null, ?string $endpoints = null): StreamResponse {
        $path = '/api/v2/rate_limits';

        $queryParams = [];
        if ($serverSide !== null) {
            $queryParams['server_side'] = $serverSide;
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
        if ($endpoints !== null) {
            $queryParams['endpoints'] = $endpoints;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetRateLimitsResponse::class);
    }
    /**
     * Lists all available roles
     *
     * @return StreamResponse<GeneratedModels\ListRolesResponse>
     * @throws StreamException
     */
    public function listRoles(): StreamResponse {
        $path = '/api/v2/roles';

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListRolesResponse::class);
    }
    /**
     * Creates custom role
     *
     * @param GeneratedModels\CreateRoleRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateRoleResponse>
     * @throws StreamException
     */
    public function createRole(GeneratedModels\CreateRoleRequest $requestData): StreamResponse {
        $path = '/api/v2/roles';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateRoleResponse::class);
    }
    /**
     * Searches mentionable roles (user-assignable + channel-assignable, built-in and custom) by name prefix for autocomplete
     *
     * @param string $query
     * @param ?int $limit
     * @param ?string $nameGt
     * @param ?string $roleType
     * @param ?bool $includeGlobalRoles
     * @return StreamResponse<GeneratedModels\SearchRolesResponse>
     * @throws StreamException
     */
    public function searchRoles(string $query, ?int $limit = null, ?string $nameGt = null, ?string $roleType = null, ?bool $includeGlobalRoles = null): StreamResponse {
        $path = '/api/v2/roles/search';

        $queryParams = [];
        if ($query !== null) {
            $queryParams['query'] = $query;
        }
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        if ($nameGt !== null) {
            $queryParams['name_gt'] = $nameGt;
        }
        if ($roleType !== null) {
            $queryParams['role_type'] = $roleType;
        }
        if ($includeGlobalRoles !== null) {
            $queryParams['include_global_roles'] = $includeGlobalRoles;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\SearchRolesResponse::class);
    }
    /**
     * Deletes custom role
     *
     * @param string $name
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deleteRole(string $name): StreamResponse {
        $path = '/api/v2/roles/{name}';
        $path = str_replace('{name}', (string) $name, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Gets status of a task
     *
     * @param string $id
     * @return StreamResponse<GeneratedModels\GetTaskResponse>
     * @throws StreamException
     */
    public function getTask(string $id): StreamResponse {
        $path = '/api/v2/tasks/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetTaskResponse::class);
    }
    /**
     * Deletes previously uploaded file. A client can delete its own uploads; deleting another user's upload needs DeleteAttachmentGlobal for uploads of other users (by default, moderators and admins; in a multi-tenant app, within the uploader's team).
     *
     * @param ?string $url
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deleteFile(?string $url = null): StreamResponse {
        $path = '/api/v2/uploads/file';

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
     * @param ?GeneratedModels\FileUploadRequest $requestData
     * @return StreamResponse<GeneratedModels\FileUploadResponse>
     * @throws StreamException
     */
    public function uploadFile(?GeneratedModels\FileUploadRequest $requestData = null): StreamResponse {
        $path = '/api/v2/uploads/file';

        $queryParams = [];
        $requestData ??= new GeneratedModels\FileUploadRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\FileUploadResponse::class);
    }
    /**
     * Deletes previously uploaded image. A client can delete its own uploads; deleting another user's upload needs DeleteAttachmentGlobal for uploads of other users (by default, moderators and admins; in a multi-tenant app, within the uploader's team).
     *
     * @param ?string $url
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deleteImage(?string $url = null): StreamResponse {
        $path = '/api/v2/uploads/image';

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
     * @param ?GeneratedModels\ImageUploadRequest $requestData
     * @return StreamResponse<GeneratedModels\ImageUploadResponse>
     * @throws StreamException
     */
    public function uploadImage(?GeneratedModels\ImageUploadRequest $requestData = null): StreamResponse {
        $path = '/api/v2/uploads/image';

        $queryParams = [];
        $requestData ??= new GeneratedModels\ImageUploadRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ImageUploadResponse::class);
    }
    /**
     * Lists user groups with cursor-based pagination
     *
     * @param ?int $limit
     * @param ?string $idGt
     * @param ?string $createdAtGt
     * @param ?string $teamID
     * @return StreamResponse<GeneratedModels\ListUserGroupsResponse>
     * @throws StreamException
     */
    public function listUserGroups(?int $limit = null, ?string $idGt = null, ?string $createdAtGt = null, ?string $teamID = null): StreamResponse {
        $path = '/api/v2/usergroups';

        $queryParams = [];
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        if ($idGt !== null) {
            $queryParams['id_gt'] = $idGt;
        }
        if ($createdAtGt !== null) {
            $queryParams['created_at_gt'] = $createdAtGt;
        }
        if ($teamID !== null) {
            $queryParams['team_id'] = $teamID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ListUserGroupsResponse::class);
    }
    /**
     * Creates a new user group, optionally with initial members
     *
     * @param GeneratedModels\CreateUserGroupRequest $requestData
     * @return StreamResponse<GeneratedModels\CreateUserGroupResponse>
     * @throws StreamException
     */
    public function createUserGroup(GeneratedModels\CreateUserGroupRequest $requestData): StreamResponse {
        $path = '/api/v2/usergroups';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\CreateUserGroupResponse::class);
    }
    /**
     * Searches user groups by name prefix for autocomplete
     *
     * @param string $query
     * @param ?int $limit
     * @param ?string $nameGt
     * @param ?string $idGt
     * @param ?string $teamID
     * @return StreamResponse<GeneratedModels\SearchUserGroupsResponse>
     * @throws StreamException
     */
    public function searchUserGroups(string $query, ?int $limit = null, ?string $nameGt = null, ?string $idGt = null, ?string $teamID = null): StreamResponse {
        $path = '/api/v2/usergroups/search';

        $queryParams = [];
        if ($query !== null) {
            $queryParams['query'] = $query;
        }
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        if ($nameGt !== null) {
            $queryParams['name_gt'] = $nameGt;
        }
        if ($idGt !== null) {
            $queryParams['id_gt'] = $idGt;
        }
        if ($teamID !== null) {
            $queryParams['team_id'] = $teamID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\SearchUserGroupsResponse::class);
    }
    /**
     * Deletes a user group and all its members
     *
     * @param string $id
     * @param ?string $teamID
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function deleteUserGroup(string $id, ?string $teamID = null): StreamResponse {
        $path = '/api/v2/usergroups/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($teamID !== null) {
            $queryParams['team_id'] = $teamID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('DELETE', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Gets a user group by ID, including its members
     *
     * @param string $id
     * @param ?string $teamID
     * @return StreamResponse<GeneratedModels\GetUserGroupResponse>
     * @throws StreamException
     */
    public function getUserGroup(string $id, ?string $teamID = null): StreamResponse {
        $path = '/api/v2/usergroups/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        if ($teamID !== null) {
            $queryParams['team_id'] = $teamID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetUserGroupResponse::class);
    }
    /**
     * Updates a user group's name and/or description. team_id is immutable.
     *
     * @param string $id
     * @param ?GeneratedModels\UpdateUserGroupRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateUserGroupResponse>
     * @throws StreamException
     */
    public function updateUserGroup(string $id, ?GeneratedModels\UpdateUserGroupRequest $requestData = null): StreamResponse {
        $path = '/api/v2/usergroups/{id}';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\UpdateUserGroupRequest();
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\UpdateUserGroupResponse::class);
    }
    /**
     * Adds members to a user group. All user IDs must exist. The operation is all-or-nothing.
     *
     * @param string $id
     * @param GeneratedModels\AddUserGroupMembersRequest $requestData
     * @return StreamResponse<GeneratedModels\AddUserGroupMembersResponse>
     * @throws StreamException
     */
    public function addUserGroupMembers(string $id, GeneratedModels\AddUserGroupMembersRequest $requestData): StreamResponse {
        $path = '/api/v2/usergroups/{id}/members';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\AddUserGroupMembersResponse::class);
    }
    /**
     * Removes members from a user group. Users already not in the group are silently ignored.
     *
     * @param string $id
     * @param GeneratedModels\RemoveUserGroupMembersRequest $requestData
     * @return StreamResponse<GeneratedModels\RemoveUserGroupMembersResponse>
     * @throws StreamException
     */
    public function removeUserGroupMembers(string $id, GeneratedModels\RemoveUserGroupMembersRequest $requestData): StreamResponse {
        $path = '/api/v2/usergroups/{id}/members/delete';
        $path = str_replace('{id}', (string) $id, $path);

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\RemoveUserGroupMembersResponse::class);
    }
    /**
     * Find and filter users
     *
     * @param ?GeneratedModels\QueryUsersPayload $payload
     * @return StreamResponse<GeneratedModels\QueryUsersResponse>
     * @throws StreamException
     */
    public function queryUsers(?GeneratedModels\QueryUsersPayload $payload = null): StreamResponse {
        $path = '/api/v2/users';

        $queryParams = [];
        if ($payload !== null) {
            try {
                $queryParams['payload'] = json_encode($payload, JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                throw new StreamException('Failed to encode query parameter "payload" to JSON: ' . $e->getMessage());
            }
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\QueryUsersResponse::class);
    }
    /**
     * Updates certain fields of the user
     * Sends events:
     * - user.presence.changed
     * - user.updated
     *
     * @param GeneratedModels\UpdateUsersPartialRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateUsersResponse>
     * @throws StreamException
     */
    public function updateUsersPartial(GeneratedModels\UpdateUsersPartialRequest $requestData): StreamResponse {
        $path = '/api/v2/users';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('PATCH', $path, $queryParams, $requestData), GeneratedModels\UpdateUsersResponse::class);
    }
    /**
     * Update or create users in bulk
     * Sends events:
     * - user.updated
     *
     * @param GeneratedModels\UpdateUsersRequest $requestData
     * @return StreamResponse<GeneratedModels\UpdateUsersResponse>
     * @throws StreamException
     */
    public function updateUsers(GeneratedModels\UpdateUsersRequest $requestData): StreamResponse {
        $path = '/api/v2/users';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UpdateUsersResponse::class);
    }
    /**
     * Returns users blocked by one user, oldest block first. Page with limit (default 500, max 500) and next.
     *
     * @param ?string $userID
     * @param ?int $limit
     * @param ?string $next
     * @return StreamResponse<GeneratedModels\GetBlockedUsersResponse>
     * @throws StreamException
     */
    public function getBlockedUsers(?string $userID = null, ?int $limit = null, ?string $next = null): StreamResponse {
        $path = '/api/v2/users/block';

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        if ($limit !== null) {
            $queryParams['limit'] = $limit;
        }
        if ($next !== null) {
            $queryParams['next'] = $next;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\GetBlockedUsersResponse::class);
    }
    /**
     * Block users
     *
     * @param GeneratedModels\BlockUsersRequest $requestData
     * @return StreamResponse<GeneratedModels\BlockUsersResponse>
     * @throws StreamException
     */
    public function blockUsers(GeneratedModels\BlockUsersRequest $requestData): StreamResponse {
        $path = '/api/v2/users/block';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\BlockUsersResponse::class);
    }
    /**
     * Claims a guest user for a regular user. The guest is deactivated and its channel memberships, owned channels, messages and reactions are moved to the claiming user by an asynchronous task. Server-side only.
     * Sends events:
     * - user.claimed
     * - user.deactivated
     *
     * @param GeneratedModels\ClaimGuestUserRequest $requestData
     * @return StreamResponse<GeneratedModels\ClaimGuestUserResponse>
     * @throws StreamException
     */
    public function claimGuestUser(GeneratedModels\ClaimGuestUserRequest $requestData): StreamResponse {
        $path = '/api/v2/users/claim_guest';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ClaimGuestUserResponse::class);
    }
    /**
     * Deactivate users in batches
     * Sends events:
     * - user.deactivated
     *
     * @param GeneratedModels\DeactivateUsersRequest $requestData
     * @return StreamResponse<GeneratedModels\DeactivateUsersResponse>
     * @throws StreamException
     */
    public function deactivateUsers(GeneratedModels\DeactivateUsersRequest $requestData): StreamResponse {
        $path = '/api/v2/users/deactivate';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\DeactivateUsersResponse::class);
    }
    /**
     * Deletes users and optionally all their belongings asynchronously.
     * Sends events:
     * - channel.deleted
     * - user.deleted
     *
     * @param GeneratedModels\DeleteUsersRequest $requestData
     * @return StreamResponse<GeneratedModels\DeleteUsersResponse>
     * @throws StreamException
     */
    public function deleteUsers(GeneratedModels\DeleteUsersRequest $requestData): StreamResponse {
        $path = '/api/v2/users/delete';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\DeleteUsersResponse::class);
    }
    /**
     * Retrieves all active live locations for a user
     *
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\SharedLocationsResponse>
     * @throws StreamException
     */
    public function getUserLiveLocations(?string $userID = null): StreamResponse {
        $path = '/api/v2/users/live_locations';

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\SharedLocationsResponse::class);
    }
    /**
     * Updates an existing live location with new coordinates or expiration time
     *
     * @param GeneratedModels\UpdateLiveLocationRequest $requestData
     * @param ?string $userID
     * @return StreamResponse<GeneratedModels\SharedLocationResponse>
     * @throws StreamException
     */
    public function updateLiveLocation(GeneratedModels\UpdateLiveLocationRequest $requestData, ?string $userID = null): StreamResponse {
        $path = '/api/v2/users/live_locations';

        $queryParams = [];
        if ($userID !== null) {
            $queryParams['user_id'] = $userID;
        }
        return StreamResponse::fromJson($this->makeRequest('PUT', $path, $queryParams, $requestData), GeneratedModels\SharedLocationResponse::class);
    }
    /**
     * Reactivate users in batches
     * Sends events:
     * - user.reactivated
     *
     * @param GeneratedModels\ReactivateUsersRequest $requestData
     * @return StreamResponse<GeneratedModels\ReactivateUsersResponse>
     * @throws StreamException
     */
    public function reactivateUsers(GeneratedModels\ReactivateUsersRequest $requestData): StreamResponse {
        $path = '/api/v2/users/reactivate';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ReactivateUsersResponse::class);
    }
    /**
     * Restore soft deleted users
     *
     * @param GeneratedModels\RestoreUsersRequest $requestData
     * @return StreamResponse<GeneratedModels\Response>
     * @throws StreamException
     */
    public function restoreUsers(GeneratedModels\RestoreUsersRequest $requestData): StreamResponse {
        $path = '/api/v2/users/restore';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\Response::class);
    }
    /**
     * Unblock users
     *
     * @param GeneratedModels\UnblockUsersRequest $requestData
     * @return StreamResponse<GeneratedModels\UnblockUsersResponse>
     * @throws StreamException
     */
    public function unblockUsers(GeneratedModels\UnblockUsersRequest $requestData): StreamResponse {
        $path = '/api/v2/users/unblock';

        $queryParams = [];
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\UnblockUsersResponse::class);
    }
    /**
     * Deactivates user with possibility to activate it back
     * Sends events:
     * - user.deactivated
     *
     * @param string $userID
     * @param ?GeneratedModels\DeactivateUserRequest $requestData
     * @return StreamResponse<GeneratedModels\DeactivateUserResponse>
     * @throws StreamException
     */
    public function deactivateUser(string $userID, ?GeneratedModels\DeactivateUserRequest $requestData = null): StreamResponse {
        $path = '/api/v2/users/{user_id}/deactivate';
        $path = str_replace('{user_id}', (string) $userID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\DeactivateUserRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\DeactivateUserResponse::class);
    }
    /**
     * Exports the user's profile, reactions and messages. Raises an error if a user has more than 10k messages or reactions
     *
     * @param string $userID
     * @return StreamResponse<GeneratedModels\ExportUserResponse>
     * @throws StreamException
     */
    public function exportUser(string $userID): StreamResponse {
        $path = '/api/v2/users/{user_id}/export';
        $path = str_replace('{user_id}', (string) $userID, $path);

        $queryParams = [];
        $requestData = null;
        return StreamResponse::fromJson($this->makeRequest('GET', $path, $queryParams, $requestData), GeneratedModels\ExportUserResponse::class);
    }
    /**
     * Activates user who's been deactivated previously
     * Sends events:
     * - user.reactivated
     *
     * @param string $userID
     * @param ?GeneratedModels\ReactivateUserRequest $requestData
     * @return StreamResponse<GeneratedModels\ReactivateUserResponse>
     * @throws StreamException
     */
    public function reactivateUser(string $userID, ?GeneratedModels\ReactivateUserRequest $requestData = null): StreamResponse {
        $path = '/api/v2/users/{user_id}/reactivate';
        $path = str_replace('{user_id}', (string) $userID, $path);

        $queryParams = [];
        $requestData ??= new GeneratedModels\ReactivateUserRequest();
        return StreamResponse::fromJson($this->makeRequest('POST', $path, $queryParams, $requestData), GeneratedModels\ReactivateUserResponse::class);
    }
}
