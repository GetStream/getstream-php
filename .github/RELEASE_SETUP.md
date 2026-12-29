# Release setup

[Release automation](../README.md#release-workflow) creates the tag and GitHub release after
approval. A signed GitHub push webhook asks Packagist to index the tag. The
`Verify Packagist publication` job polls the [Composer index](https://repo.packagist.org/p2/getstream/getstream-php.json)
for the released version and source commit. GitHub Actions only needs read access to
repository contents for this check.

## Configure the webhook

1. Confirm that [the package](https://packagist.org/packages/getstream/getstream-php)
   points to `https://github.com/GetStream/getstream-php`.
2. In **Settings → Webhooks**, check for an active Packagist hook before adding one.
   Follow [Packagist's GitHub hook instructions](https://packagist.org/about#how-to-update-packages)
   to configure the maintainer username, JSON payload, webhook secret and push events.
   Keep the credential in the webhook's **Secret** field. Update it when the
   maintainer rotates the token or transfers responsibility.
3. After a push, check **Recent Deliveries** and confirm that Packagist picked up the commit.

## Troubleshooting

- If the verification job fails, check the delivery for `refs/tags/<tag>`. A 202
  response means Packagist queued the update. Check that the version and
  `source.reference` in the Composer index match the tag and its commit.
- If the delivery failed, check the hook configuration and the maintainer's access.
  If Packagist reports a 403 while fetching GitHub data, check its
  [worker IPs](https://packagist-org-network.s3-eu-west-1.amazonaws.com/ip-address-list)
  against any GitHub IP restrictions.
- After fixing the cause, redeliver the tag push from **Recent Deliveries** or use
  **Update** on the package page. Rerun the failed verification job for that release.
  The original tag and GitHub release already exist.
- To check the latest GitHub release independently, run **Release** from the default
  branch with `resync_packagist` selected. This option verifies the latest release
  without triggering a recrawl or creating a tag.
