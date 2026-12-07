# Contact Form 7 Google Analytics (WordPress plugin)

Slug `cf7-google-analytics` on wordpress.org.

## Remotes and branches
- `github` (macbookandrew/cf7-google-analytics) is the main remote: PRs, releases and deploys happen there.
- `origin` is a GitLab copy. Push `master` and tags to it separately.
- Branches are named `release/<version>` and merged into `master` through a PR.

## Releasing
Only publishing a GitHub release deploys (`.github/workflows/deploy-plugin.yml`). Pushing to `master` or pushing a
bare tag does nothing. The deploy updates SVN trunk, creates the SVN tag and syncs `.wordpress-org/` to SVN assets.

Before publishing, bump the version in all three places and keep them equal to the release tag (no `v` prefix, e.g. `1.8.13`):
- `Stable tag:` in `readme.txt` (and add a changelog entry)
- `Version:` in the header of `cf7-google-analytics.php`
- `CF7GA_PLUGIN_VERSION` in `cf7-google-analytics.php` (also the cache-busting version for the JS)

This applies to readme-only releases too, such as a "Tested up to" bump.

After the release PR merges, publish the release: `gh release create <version> --generate-notes` (it creates the
tag if missing), or Releases → "Draft a new release" on GitHub. Pushing a tag does not create a release.

Release creation is deliberately manual. Don't automate it from a tag push: a release created by a workflow's
`GITHUB_TOKEN` does not trigger `release: published`, so the deploy would never run. Making tag pushes deploy would
mean triggering the deploy workflow on tags again, so any stray tag would ship to wordpress.org.

## Files to keep in sync
- `README.md` is generated from `readme.txt` (grunt `wp_readme_to_markdown`). Change both together.
- `readme.txt` uses CRLF line endings. Keep them.
- `js/*.min.js` are built from `js/*.js`. Rebuild after any JS change, e.g. `terser js/admin.js -c -m -o js/admin.min.js`.

## Checks
`.github/workflows/checks.yml` runs on PRs and pushes to `master`:
- **PHPCS** with `phpcs.xml` (WordPress standards plus PHPCompatibility). Locally: `composer install`, then `composer lint`.
  Keep `minimum_wp_version` in `phpcs.xml` equal to "Requires at least" in `readme.txt`.
- **Plugin Check** (wordpress.org/plugins/plugin-check) on the files that ship: the repo minus `.distignore`.
  The plugin team requires every Plugin Check issue to be resolved. The trademark and name-mismatch warnings
  about the plugin's display name are a known, deliberate exception (ignored in CI): the name is kept for existing users.

New dev-only files must be added to `.distignore`, or the deploy will publish them to wordpress.org.
