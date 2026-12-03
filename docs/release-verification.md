# Release and Repository Verification

## Canonical repository and release workflow

- Repository: [Amsket/JobStart](https://github.com/Amsket/JobStart), private.
- [PR #31](https://github.com/Amsket/JobStart/pull/31) integrated the PHP implementation into `develop`.
- [PR #32](https://github.com/Amsket/JobStart/pull/32) advanced the existing `release/1.0.0` branch from `develop` through a normal merge.
- [PR #33](https://github.com/Amsket/JobStart/pull/33) merged the release to `master`.
- Documentation follow-up PRs #34-#39 kept the required branches synchronized.
- No branch history was force-pushed or rewritten.

## Verified application release

The annotated `v1.0.0` tag points to verified PHP release commit `154cad75b21fe87dc49fbfc557600fa1cb711aab` on the stable `master` line. The current GitHub release describes the PHP application. No release tag changes are part of the current documentation cleanup.

## Clean-clone acceptance

The release was cloned directly from GitHub at tag `v1.0.0` in a separate temporary directory. These commands follow the README:

```sh
git clone --branch v1.0.0 --single-branch https://github.com/Amsket/JobStart.git <fresh-directory>
php scripts/reset-demo.php
JOBSTART_DB="$PWD/storage/demo.sqlite" php -S 127.0.0.1:8001 -t public public/router.php
env TZ=UTC php tests/integration.php
find app public tests scripts -name '*.php' -print0 | xargs -0 -n1 php -l
```

Results: PHP 8.6.0, SQLite 3.54.1; six synthetic accounts, seven seed opportunities and three seed applications; SQLite `integrity_check=ok`; integration suite 208/208; all 10 PHP files passed lint. Browser acceptance created opportunity #8, submitted an application, accepted it, confirmed the student-visible status after server restart, and opened the administrator dashboard. A student request to the administrator route returned HTTP 403. With external HTTPS requests blocked, local styling and the mobile catalog remained available. Raw logs and screenshots are under `docs/evidence/final-tag/`.

A browser resource message was recorded for the deliberately denied HTTP 403 request. It was the expected authorization response; no uncaught page error was recorded.

## Release gates

| Gate | Result | Evidence |
|---|---|---|
| Canonical repository and required PR flow | VERIFIED | PR #31, #32, #33 and documentation follow-ups |
| PHP release tag | VERIFIED | `v1.0.0` points to the tested PHP release commit above |
| Automated suite and syntax | VERIFIED | 208 passed; 10 PHP lint checks |
| Student, publisher and administrator workflows | VERIFIED | Clean-clone browser workflow and integration suite |
| Persistence and database integrity | VERIFIED | Restart workflow and SQLite integrity check |
| Negative authorization cases | VERIFIED | HTTP 403 and integration security cases |
| Offline essential styling | VERIFIED | Local assets served with external HTTPS blocked |
| Instructor access | OWNER ACTION | Private repository; instructor identity was not provided for verification |
| Live presentation | OWNER ACTION | Deliver the prepared walkthrough on December 3 |

This is an individual project. No human review or team contribution is claimed.
