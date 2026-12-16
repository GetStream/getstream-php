# Release Setup Guide

This guide explains how releases reach Packagist.

## Setup Steps

### 1. Submit the Package

1. Sign in to [packagist.org](https://packagist.org)
2. Click "Submit" and enter the repository URL: `https://github.com/GetStream/getstream-php`
3. Packagist detects the package name from `composer.json`

### 2. Add GitHub Secrets

1. Go to the repository settings: https://github.com/GetStream/getstream-php/settings/secrets/actions
2. Add these secrets for the tests:
   - `STREAM_API_KEY`: your Stream API key
   - `STREAM_API_SECRET`: your Stream API secret

### 3. Add the Packagist Webhook

Packagist's automatic hook sync cannot create the webhook for this repository, so a repository admin adds it by hand:

1. Go to https://github.com/GetStream/getstream-php/settings/hooks/new
2. **Payload URL**: `https://packagist.org/api/github?username=PACKAGIST_USERNAME`, using the username of a package maintainer
3. **Content type**: `application/json`
4. **Secret**: that maintainer's Safe API token from https://packagist.org/profile/
5. **Events**: "Just the push event"

GitHub's ping delivery should get a `202` from Packagist.

### 4. Set Up the Backup Announce

The release workflow's "Announce to Packagist" job asks Packagist to recrawl after each release, in case the webhook stops working. Set it up with a different maintainer than the webhook's, so one account change can't stop both:

1. Set the repository variable `PACKAGIST_USERNAME` to that maintainer's Packagist username
2. Add the repository secret `PACKAGIST_TOKEN` with that maintainer's Safe API token

Each announce shows the package as "Legacy Auto-Update, Needs Attention" on Packagist until the next webhook delivery. That label is harmless.

## How It Works

Releases are driven by [release-please](https://github.com/googleapis/release-please).
The Releases section of `README.md` is the reference; the short version is that merging
a PR with a conventional title updates a bot-authored Release PR, and merging that
Release PR, once a reviewer of the `release` environment approves the release run,
creates the tag and the GitHub Release. The webhook then tells Packagist about the new tag, and the announce job asks it again.

If a version is missing on Packagist, a package maintainer can click **Update** on the [package page](https://packagist.org/packages/getstream/getstream-php), or dispatch `Release` with `resync_packagist` checked.

## Troubleshooting

1. **"Package not found"**: Ensure the package is submitted to Packagist first
2. **New tag missing on Packagist**: Check the webhook's recent deliveries in the repository settings. A `403` means the webhook maintainer's account or Safe API token changed: recreate the webhook with an active maintainer's username and token
3. **"Tests failing"**: Check that all tests pass before creating a release
4. **"Version already exists"**: Use a new version number

### Checking Status

- **GitHub Actions**: https://github.com/GetStream/getstream-php/actions
- **Packagist Package**: https://packagist.org/packages/getstream/getstream-php
- **Test Installation**: `composer require getstream/getstream-php`

## Security Notes

- Never commit API tokens to the repository
- Use GitHub Secrets for all sensitive data
- Rotate the Packagist tokens when a maintainer leaves, and update the webhook secret and `PACKAGIST_TOKEN` to match
- Monitor the Actions logs for any security issues
