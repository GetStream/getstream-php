# GetStream PHP SDK

The official PHP server-side SDK for Stream Chat, Video, Activity Feeds and Moderation.

## Installation

Install via Composer:

```bash
composer require getstream/getstream-php
```

## Current version

**v13** is the current major version of `getstream/getstream-php`. The latest release is on the [releases page](https://github.com/GetStream/getstream-php/releases). Docs: [Chat](https://getstream.io/chat/docs/php/), [Video](https://getstream.io/video/docs/api/), [Feeds](https://getstream.io/activity-feeds/docs/php/) and [Moderation](https://getstream.io/moderation/docs/php/).

## Build with AI coding agents

Stream's [agent skills](https://getstream.io/agent-skills/docs/installation/) give AI coding agents such as Claude Code, Cursor and Codex current knowledge of Stream's SDKs and docs. Install the Stream CLI and the skills:

```bash
curl -fsSL https://getstream.io/cli.sh | bash
getstream init
```

Then ask the `/stream` skill, for example:

```
/stream how do I create a user token with the PHP SDK?
```

To let your agent look up Stream API endpoints and query your Stream apps, add [Stream's MCP server](https://getstream.io/cli/docs/mcp/). In Claude Code:

```bash
claude mcp add --transport http stream https://mcp.getstream.io/mcp
```

## Upgrading from v12?

See [v12 → v13](MIGRATION_v12_to_v13.md). HTTP JSON is unchanged. `getActivity`, campaign responses, and the new enum constants changed. Property types stay `string`.

## Migrating from stream-chat-php?

If you are currently using [`stream-chat-php`](https://github.com/GetStream/stream-chat-php), we have a detailed migration guide with side-by-side code examples for common Chat use cases. See the [Migration Guide](docs/migration-from-stream-chat-php/README.md).

✨ With an AI coding agent, the `/stream-backend` skill ports your integration call by call: it inventories every legacy call site, keeps behavior identical where it can, and lists by file and line the calls that change or need your decision, for you to review before you ship. It comes with the [agent skills](#build-with-ai-coding-agents). See [stream-backend](https://github.com/GetStream/agent-skills/tree/main/skills/stream-backend).

## Configuration

Copy `.env.example` to `.env` and configure:

```bash
cp .env.example .env
```

Required environment variables:

```env
STREAM_API_KEY=your_api_key_here
STREAM_API_SECRET=your_api_secret_here
STREAM_BASE_URL=https://chat.stream-io-api.com
```

## Connection Pool Tuning

```php
$client = (new GetStream\ClientBuilder())
    ->apiKey($apiKey)
    ->apiSecret($apiSecret)
    ->maxConnsPerHost(100) // default 100 (per-host concurrency cap, see runtime caveats)
    ->idleTimeout(55)      // default 55s (per-connection lifetime cap, see runtime caveats)
    ->connectTimeout(10)   // default 10s
    ->requestTimeout(30)   // default 30s
    ->build();
```

**Per-call timeout override:**

```php
$response = $client->getHttpClient()->request(
    'GET', $url, $headers, null, ['timeout' => 2]
);
```

Per-call `curl` overrides replace (do not merge with) the client-level `curl` options, since Guzzle unions options shallowly. Only `['timeout' => N]` is documented for per-call use.

**Runtime caveats.** `maxConnsPerHost` and `idleTimeout` are enforced via libcurl's persistent multi-handle pool (`CURLMOPT_MAX_HOST_CONNECTIONS` and `CURLOPT_MAXLIFETIME_CONN`). They take effect only when the SDK client is reused across requests within a single PHP process: long-running runtimes such as Swoole, RoadRunner, ReactPHP, and CLI daemons. Instantiate the SDK client once and reuse it. Under PHP-FPM (and one-shot CLI scripts) the PHP process exits at the end of each request, so there is no cross-request pool to size; the per-call request and connect timeouts still apply. `idleTimeout` requires libcurl 7.80.0 (Nov 2021) or later; pooling still works without it on older builds, just without active lifetime cycling.

**Escape hatch:** Passing your own client via `->httpClient($mine)` skips all 4 knobs; your client is used as-is.

## Retries (opt-in)

Auto-retry is off by default: the client makes exactly one attempt and surfaces errors unchanged. Enable it with `->retry(new RetryConfig(...))`:

```php
$client = GetStream\ClientBuilder::fromEnv()
    ->retry(new RetryConfig(enabled: true, maxAttempts: 3, maxBackoff: 30.0))
    ->build();
```

When enabled, a failed attempt is retried only if all of the following hold: the method is `GET` or `HEAD`; the failure is an HTTP 429 (and not marked `unrecoverable`) or a transport error (`StreamTransportException`); and fewer than `maxAttempts` attempts have been made. Writes (`POST`/`PUT`/`PATCH`/`DELETE`) and any other 4xx/5xx status are never retried.

Backoff honors a parsed `Retry-After` header when present (capped at `maxBackoff`, no jitter); otherwise it uses exponential backoff with full jitter, also capped at `maxBackoff`. On exhaustion, the last attempt's error is thrown unchanged.

**Breaking change from earlier versions:** this SDK previously retried HTTP 429 responses on every request automatically (`maxRetries`, default 3). That always-on behavior is gone; retries are now opt-in via `RetryConfig` and apply only to `GET`/`HEAD`.

## Logging

The SDK emits structured events through a [PSR-3](https://www.php-fig.org/psr/psr-3/) `Psr\Log\LoggerInterface`. No logger is injected by default (`Psr\Log\NullLogger`, a no-op); pass your own via `->logger(...)`:

```php
$client = (new GetStream\ClientBuilder())
    ->apiKey($apiKey)
    ->apiSecret($apiSecret)
    ->logger($myPsr3Logger)
    ->build();
```

Events emitted:

| Event | Level | When |
|---|---|---|
| `client.initialized` | INFO | Once, at construction |
| `http.request.sent` | DEBUG | Before each HTTP attempt |
| `http.response.received` | DEBUG | After any HTTP response, including 4xx/5xx (status codes are data, not a failure) |
| `http.request.failed` | ERROR | Transport failure that surfaces to the caller unchanged (connection reset, timeout, DNS failure, TLS handshake failure) — no HTTP response was received |
| `http.request.failed` | DEBUG | Also emitted, with a `retry.attempt` field, right before each retry backoff sleep (see [Retries](#retries-opt-in)) |

The SDK never sets the logger's minimum level; that's the caller's responsibility.

**Bodies are not logged by default.** Enable with `->logBodies(true)`; this emits one WARN at construction and adds (key-redacted) `http.request.body` / `http.response.body` fields to the DEBUG events. Query values for `api_key`, `api_secret`, `token` and top-level JSON body keys `api_secret`, `token`, `password` are always redacted (case-insensitive for query values), whether or not body logging is on. No headers are ever logged.

```php
$client = (new GetStream\ClientBuilder())
    ->apiKey($apiKey)
    ->apiSecret($apiSecret)
    ->logger($myPsr3Logger)
    ->logBodies(true)
    ->build();
```

## Code Generation

Generate API methods from OpenAPI spec:

```bash
./generate.sh
```

## Testing

Run tests:

```bash
# Run all tests
make test

# Run unit tests only
make test-unit

# Run integration tests (requires API credentials)
make test-integration
```

A test in the `integration` group talks to a live Stream app and needs credentials. `make test-unit` excludes that group and needs none; `make test-integration` runs only that group. Both select by group, so every test lands in exactly one lane.

CI follows the same split:

| When | What runs | Gates |
| --- | --- | --- |
| Pull request | `make lint` and `make test-unit` on PHP 8.1 to 8.3 | yes, `🧪 Tests` |
| Daily at 12:00 UTC | `make test-integration` | no, a red run opens an issue |
| Release PR merged | nothing on the default branch, the unit lane on `N.x` | `N.x` only |

## Usage

### Basic Setup

```php
<?php
require_once 'vendor/autoload.php';

use GetStream\ClientBuilder;

$feedsClient = ClientBuilder::fromEnv()->buildFeedsClient();
$feed = $feedsClient->feed('user', 'john-doe');
```

### Working with Activities

```php
use GetStream\GeneratedModels\AddActivityRequest;

// Create an activity
$activity = new AddActivityRequest(
    actor: 'user:john',
    verb: 'post',
    object: 'message:123',
    text: 'Hello World!'
);

$response = $feedsClient->addActivity($activity);

// Access the typed response data
$createdActivity = $response->getData()->activity;
echo "Activity ID: " . $createdActivity->id;

// Or access HTTP metadata
echo "Status: " . $response->getStatusCode();
```

### Moderate content

Stream Moderation is a standalone product: it checks content from any app, such as posts, comments, profiles or reviews, and does not need Stream Chat. Send the content with your own `entityType` and the key of a [policy](https://getstream.io/moderation/docs/php/configuration/policies/) you created in the dashboard:

```php
use GetStream\ClientBuilder;
use GetStream\GeneratedModels\CheckRequest;
use GetStream\GeneratedModels\ModerationPayload;

$moderationClient = ClientBuilder::fromEnv()->buildModerationClient();

$response = $moderationClient->check(new CheckRequest(
    entityType: 'forum:post', // your own content type
    entityID: 'post-123',
    entityCreatorID: 'user-42',
    configKey: 'custom:my-policy',
    moderationPayload: new ModerationPayload(texts: ['I will hurt you, you idiot']),
));

// "keep", "flag" (needs review) or "remove"
if ($response->getData()->recommendedAction !== 'keep') {
    // hide or hold the post; it is also in the review queue on the dashboard
}
```

See the [Moderation getting started guide](https://getstream.io/moderation/docs/php/) and the [Check API docs](https://getstream.io/moderation/docs/php/content-moderation/check/).

## Method arguments

> **Note:** Pass required arguments and the request object in order, and optional query parameters as **named arguments** (e.g. `$feedsClient->deleteActivity('activity-id', hardDelete: true)`).
> A new query parameter can appear anywhere among the optional ones, so passing them by position may send a value to the wrong parameter after an SDK update.

## Models

> **Note:** When constructing models directly, always use **named arguments** (e.g. `new Message(text: 'hello')`).
> Positional argument usage is not supported and may break across SDK updates as parameter order is not guaranteed.

### Automatic JSON Parsing

Generated models automatically handle JSON parsing and serialization:

```php
// Models parse JSON based on constructor types
$response = $feedsClient->addActivity($request);
$activity = $response->getData()->activity;  // Fully typed object
```

### Custom JSON Key Mapping

Override field names using the `JsonKey` attribute:

```php
use GetStream\GeneratedModels\JsonKey;

class CustomModel extends BaseModel {
    public function __construct(
        #[JsonKey('fids')]
        public ?array $feedIds = null,    // Maps to "fids" instead of "feed_ids"
    ) {}
}
```

### Response Access

```php
$response = $feedsClient->addActivity($request);

// Typed response data
$activity = $response->getData()->activity;

// HTTP metadata
$statusCode = $response->getStatusCode();
```

## Code Generation

The client regenerates itself on every chat production release:

1. chat attaches its `openapi` generator to the release and publishes the matching `openapi-vX` spec release in [protocol](https://github.com/GetStream/protocol).
2. protocol notifies this repo, and the **Regenerate** workflow opens one PR from `regen/auto`, titled `feat: regenerate client from openapi-vX`. Its `BEGIN_COMMIT_OVERRIDE` block lists the changelog lines.
3. Once the required checks pass and the **Regen integration** run passes on the PR's head commit, the PR merges itself, and release-please adds those lines to the Release PR. Merging the Release PR ships, as described below.

A regen PR waits for a human when its changelog carries a `BREAKING CHANGE:` footer, when the `Breaking changes check` finds an approved breaking change in the new spec, or when a required check fails. For each approved breaking change with wire lines or `getstream-php` sdk lines, the regen writes `BREAKING CHANGE:` footers from the lines chat allowlisted and titles the PR `feat!:`, so the check passes and the PR only waits for a human to merge it. A ticket chat approved for getstream-go only has no PHP lines, so the check fails until a human names it in the PR body, also on a `feat!:` PR. Because PHP callers pass arguments by position or by name, the `Breaking changes check` also compares the public methods of every PR, hand-written ones included, against its base, and fails on each removed method and each method whose arguments were renamed or moved, unless the title has `!` or the PR is labelled `sdk-not-breaking`. A regen PR can fail this comparison too, when a generator change alone breaks a caller; it then waits for a human, who handles it as one of the breaking-change cases below. Only `getstream-sdk-bot` can push to `regen/**`.

### Manual cases

- **Regenerate now:** run **Regenerate** from the Actions tab with an `openapi-vX` tag, or leave it empty for the latest. Locally, `SPEC_TAG=openapi-vX ./generate.sh` does the same with the generator built from a `../chat` checkout at that tag.
- **A breaking change that breaks this SDK:** when the regen titled the PR `feat!:`, review its footers. It moves on to each newer spec until you rename the PR or edit its body, which keeps it on the spec you judged. Otherwise add `!` to the PR title, and before `END_COMMIT_OVERRIDE` add a blank line and `BREAKING CHANGE: <what breaks for customers>`. Then merge it yourself in a breaking-change window, with a `MIGRATION_vX_to_vY.md` guide.
- **An approved breaking change that does not break this SDK:** label the PR `sdk-not-breaking` and name each ticket the check lists in the PR body. When the regen titled it `feat!:`, also drop the `!` and delete the entries that carry a `BREAKING CHANGE:` footer. The next Regenerate run merges it, daily at 06:23 UTC or when you start one.
- **Failed integration tests:** the tests share their Stream app with other SDKs' CI, so the Regenerate run reruns a red or cancelled **Regen integration** run by itself for up to three attempts, and merges the PR when one passes. If the third attempt is red too, it pings the group, at most once a day: fix the cause or rerun it again; a pass merges the PR. If no run started for the PR's head commit, start **Regen integration** on `regen/auto` from the Actions tab.
- **Rewrite a changelog line:** edit the `BEGIN_COMMIT_OVERRIDE` block in the merged PR's body, then run the **Release** workflow to rebuild the Release PR. Keep ticket IDs out of PR titles, because a title becomes a changelog line.

## Development

### Release Workflow

Releases are driven by [release-please](https://github.com/googleapis/release-please).

- Merge PRs to `master` with conventional-commit titles, using **Squash and merge**. The
  title becomes the commit subject and decides the next version: `feat:` is a minor,
  `fix:` and `perf:` are a patch, `feat!:` or `<type>(scope)!:` is a major. Other types
  (`chore`, `ci`, `docs`, `test`, `refactor`) ship nothing. Keep the ticket prefix after
  the type, as in `feat: [FEEDS-1350] add feed retention endpoint`.
- release-please keeps a Release PR open with the version bump in `composer.json`,
  `src/Constant.php` and `CHANGELOG.md`. Never edit those versions by hand; the
  `// x-release-please-version` comment in `src/Constant.php` is what the updater
  anchors on.
- Its runs are created held at `action_required` until someone clicks **Approve and
  run**, because release-please opens the PR with `GITHUB_TOKEN`. The unit lane then
  reports `skipped` and `🧪 Tests` goes green without running a test. The skip only applies while the diff is nothing but what release-please writes, down to the version line in each version file, so a code or dependency change pushed onto a Release PR by hand runs the unit lane like any other PR.
- Merging the Release PR starts a release run that waits for a reviewer of the `release` environment to approve it. It then creates the tag and the GitHub Release on that merge commit. On `master`, the release skips another test run because the Release PR only updates the version and changelog on an already-tested commit. A hotfix release from `N.x` runs the unit lane first, since its commits were pushed without a PR. A tag and a GitHub Release cannot be withdrawn.

The signed GitHub push webhook tells Packagist to index each tag. The release workflow
checks that Composer lists the released version at the expected commit. If that check
fails, [check the webhook delivery](.github/RELEASE_SETUP.md#troubleshooting) and rerun
the failed job. To verify the latest GitHub release at any time, dispatch `Release`
with `resync_packagist` checked. This only reads publication status.

To force a specific version, type `Release-As: X.Y.Z` in the commit message box of the
squash dialog when merging a PR; the PR description is not copied there. To hotfix while
`master` carries unreleased work, branch `N.x` from the last tag, cherry-pick the fix,
and merge the Release PR that release-please opens against that branch.

### Linting and Code Quality

```bash
# Run all available linting checks
make lint

# Run PHPStan static analysis only
make phpstan

# Fix code style issues (requires php-cs-fixer)
make cs-fix

# Run comprehensive quality checks (lint + tests)
make quality
```

### Testing

```bash
# Run all tests
make test

# Run unit tests only
make test-unit

# Run integration tests
make test-integration
```