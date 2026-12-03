# Release and Repository Verification

## Canonical remote and history

- Repository: [Amsket/JobStart](https://github.com/Amsket/JobStart), private, owner has push/admin access.
- `Amsket/Jobstart-PHP` returned 404; the owner confirmed `Amsket/JobStart` as canonical.
- The PHP line was integrated through [PR #31](https://github.com/Amsket/JobStart/pull/31) into `develop`.
- Existing release branch history was inspected: `release/1.0.0` was an ancestor of develop with common base `bf9fd36a5cf11ec7ae8aeb775221396b6f7097dd`; it was advanced by [PR #32](https://github.com/Amsket/JobStart/pull/32), a normal merge with no force update.
- PHP release was merged into `master` through [PR #33](https://github.com/Amsket/JobStart/pull/33).
- Original annotated Node `v1.0.0` object `ce20eae86a545607acaf94d108cfaa8c44160fe0` is preserved as `legacy-node-v1.0.0`, still peeling to `e11bd1f4187244fa0fed46d1450b4caec9fa03d2`.
- Corrected `v1.0.0` is an annotated PHP tag on master. It was updated with a guarded expected-old-tag lease; no branch was force-pushed or deleted.
- The prior GitHub release body, Node.js setup documents, and historical evidence are preserved in [`docs/archive/legacy-node/`](archive/legacy-node/INDEX.md); the prior release had no assets.

## Verified release reference

The clean-clone acceptance used the tag `v1.0.0`, which resolved to commit `154cad75b21fe87dc49fbfc557600fa1cb711aab` at the time of the run. This is the final PHP application merge from PR #33. GitHub release: https://github.com/Amsket/JobStart/releases/tag/v1.0.0.

| Ref | Verified SHA at release acceptance | State |
|---|---|---|
| `develop` | `9e91e6118ca02eb54ed7c1f0bed0d72bbd7e8ee4` | PHP source and evidence integrated through PR #31 |
| `release/1.0.0` | `95eda907f20a0f08a6555f70f6cd50462adeaddc` | Updated from develop through PR #32 |
| `master` | `154cad75b21fe87dc49fbfc557600fa1cb711aab` | PHP release merged through PR #33; target of corrected v1.0.0 |
| `v1.0.0` | `154cad75b21fe87dc49fbfc557600fa1cb711aab` (peeled) | Annotated PHP release tag |
| `legacy-node-v1.0.0` | original tag object `ce20eae86a545607acaf94d108cfaa8c44160fe0`; peeled Node commit `e11bd1f4187244fa0fed46d1450b4caec9fa03d2` | Exact original annotated tag object retained |

The documentation follow-up PRs may add later documentation-only merge commits to all three branches. The release code and tagged PHP tree remain identical; the exact tagged, tested release SHA is recorded above.

## Remote clean-clone acceptance

A new clone was created directly from GitHub at `v1.0.0` in a separate temporary directory. Commands followed the README:

```sh
git clone --branch v1.0.0 --single-branch https://github.com/Amsket/JobStart.git <fresh-directory>
php scripts/reset-demo.php
JOBSTART_DB="$PWD/storage/demo.sqlite" php -S 127.0.0.1:8001 -t public public/router.php
env TZ=UTC php tests/integration.php
find app public tests scripts -name '*.php' -print0 | xargs -0 -n1 php -l
```

Actual results: homepage HTTP 200; PHP 8.6.0, SQLite 3.54.1; demo initialization created 6 synthetic accounts, 7 opportunities and 3 applications; database integrity `ok`; integration 208/208; all 10 PHP files passed lint. Browser testing created opportunity #8, submitted an application, accepted it, verified the student-visible status after server restart, and opened the admin dashboard. The student’s admin request returned HTTP 403. With HTTPS blocked, the mobile catalog remained styled at 390×844 without horizontal overflow. Exact logs and screenshots are under `docs/evidence/final-tag/`.

The browser emitted a console “resource 403” message for the deliberately unauthorized admin request; this was the expected rejection, not a JavaScript exception. No uncaught page errors were recorded.

## Release gates

| Gate | Result | Evidence |
|---|---|---|
| Canonical repo, branches and release PR | VERIFIED | PR #31, #32, #33; branch refs above |
| Original tag and release notes preserved | VERIFIED | `legacy-node-v1.0.0`, `docs/archive/legacy-node/` |
| PHP `v1.0.0` tag points to master | VERIFIED | Git tag object and peeled commit above |
| Automated suite and PHP syntax | VERIFIED | 208 passed; 10 lint checks; `docs/evidence/final-tag/` |
| All three roles and persistence | VERIFIED | Tag-clone browser evidence and SQLite checks |
| Security negative cases | VERIFIED | 208 suite includes expiry, ownership, duplicate, CSRF and role rejection |
| Responsive coverage | VERIFIED | 80 checks across 20 screens; `docs/responsive-verification.md` |
| Offline essential styling | VERIFIED | Local Tailwind/JS/CSS under blocked HTTPS |
| Instructor access | BLOCKED | Private repository; no instructor identity was supplied to verify access |
| Live presentation | OWNER ACTION | Scheduled for December 3; perform the prepared 8–10 minute walkthrough |

No human reviews or team contribution are claimed. The project is individual.
