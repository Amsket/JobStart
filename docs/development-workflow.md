# Branch and Pull Request Workflow

## Required academic flow

- `master` is the stable release branch.
- `develop` integrates completed features.
- Feature work branches from `develop` and merges through a PR.
- `release/1.0.0` is advanced from `develop`, then merged into `master` by PR.
- Corrections made during a release are synchronized to `develop` through PRs.

## Completed JobStart flow

The final PHP release used [PR #31](https://github.com/Amsket/JobStart/pull/31) to integrate the application and evidence into develop, [PR #32](https://github.com/Amsket/JobStart/pull/32) to advance the pre-existing release branch with a normal merge commit, and [PR #33](https://github.com/Amsket/JobStart/pull/33) to merge the PHP release to master. No branch history was force-pushed or deleted.

The annotated `v1.0.0` release tag points to the verified PHP application commit on `master`. Exact release refs and clean-clone results are in `docs/release-verification.md`.

## Verification expectations

Before a release PR is merged, run PHP syntax validation, the full integration suite, applicable manual scenarios, and whitespace/diff review. Record actual commands and results. Label historical runs as historical and do not claim human review unless it happened.

This is an individual project. Commits and PRs show the implementation and release work, but do not imply peer participation. The owner should verify instructor read access and explain the work during the live presentation.
