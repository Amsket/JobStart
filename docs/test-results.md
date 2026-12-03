# Test Results

## Environment

- Local runtime: PHP 8.6.0, PDO SQLite, mbstring, SQLite 3.54.1.
- Independent PHP 8.3.6 success was previously reported, but its raw run log is unavailable and it was not reproduced here.
- Local timezone: America/Mexico_City; automated integration suite runs with `TZ=UTC` and covers date rules.
- The manual browser uses an isolated database; automated HTTP integration creates its own server and test database.

## Automated integration checks

The suite completed **208 passed, 0 failed** in five consecutive historical runs on November 25, 2026. Full logs: `docs/evidence/test-run-2026-11-25-repeat-1.txt` through `repeat-5.txt`.

Coverage includes empty install, schema and seeds, SQLite integrity, transactions and rollback, migrations, authentication and sessions, CSRF, validation/messages, roles, filters, portfolio and opportunity operations, status transitions, closed/expired opportunities, duplicate and concurrent applications, and persistence after server restart. Availability is checked with bounded HTTP requests rather than a fixed startup delay.

### Fresh acceptance run — December 2, 2026

From a separate local clone at code SHA `fa0333ef9700c2089c90ed094c2c71af7b3d774a`:

```sh
env TZ=UTC php tests/integration.php
find app public tests scripts -name '*.php' -print0 | xargs -0 -n1 php -l
```

Actual result: **208 passed, 0 failed**; all **10 PHP files** passed syntax validation. The exact timed records are in `docs/evidence/test-run-2026-12-02-final.txt`, `docs/evidence/php-lint-2026-12-02-final.txt`, and runtime details in `docs/evidence/runtime-check-2026-12-02.txt`.

## Final PHP-only submission cleanup re-run — December 2, 2026

After removing obsolete submission material and rewriting the PHP setup documentation, the complete suite was executed again against source commit `eff340de6f3a7e7ed48e156cbb7f28a95ca9b66d`. Application and test files were unchanged by this documentation-only cleanup. Result: **208 passed, 0 failed**. The exact command and full output are in `docs/evidence/test-run-2026-12-02-php-only-cleanup.txt`. All 10 PHP files also passed `php -l`.

## Negative and regression cases

The suite verifies server-side rejection for an expired or closed opportunity, cross-account profile/project modification, duplicate and concurrent applications, missing CSRF tokens, unauthorized administration, invalid URLs, oversized fields, and invalid registration. It compares persisted database state, not just frontend messages.

A controlled mutation removed the password minimum rule; two checks failed as expected (206 passed, 2 failed). The rule was restored before the accepted run. This deliberate failed run is not counted as a passing result; its log is `docs/evidence/test-run-password-mutation-2026-11-25.txt`.

## Browser acceptance and persistence

The clean local clone ran the publisher → student → publisher → student → administrator flow. Publisher Mariana created opportunity #8; student Ana applied; the publisher accepted; Ana saw the updated status; the administrator opened the global dashboard. The accepted application persisted in SQLite after navigation/restart, and SQLite integrity was OK. Full evidence: `docs/evidence/clean-clone-2026-12-02.txt` and `docs/evidence/screenshot-index.md`.

The final responsive sweep checked 20 public, student, publisher and administrator routes at 1440×900, 1280×800, 768×1024 and 390×844: 80 checks with zero horizontal overflow and no uncaught page/JavaScript errors. Screenshots and per-screen metrics are under `docs/evidence/responsive/`. With HTTPS blocked on the final tag clone, local CSS, JavaScript and Tailwind assets remained available; Google Fonts was optional and the mobile menu remained usable.

## Manual-case coverage and limitations

Twelve manual cases are recorded in `docs/manual-tests-revision-2.md`, including four negative cases. Authentic screenshots for major student, publisher, administrator, validation, and rejection screens are indexed in `docs/evidence/screenshot-index.md`. The latest fresh evidence is dated December 2.

The final clean clone was created directly from GitHub at `v1.0.0`, SHA `154cad75b21fe87dc49fbfc557600fa1cb711aab`. It initialized from the README, started successfully, logged into all three roles, completed a publish→apply→accept→track flow, and confirmed persistence after server restart. The full suite passed 208/208; all 10 PHP files passed lint. Student administration access returned HTTP 403. Exact logs and screenshots are in `docs/evidence/final-tag/`. No formal load test or full accessibility audit was run. Physical devices were not used.
