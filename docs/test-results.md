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

## Negative and regression cases

The suite verifies server-side rejection for an expired or closed opportunity, cross-account profile/project modification, duplicate and concurrent applications, missing CSRF tokens, unauthorized administration, invalid URLs, oversized fields, and invalid registration. It compares persisted database state, not just frontend messages.

A controlled mutation removed the password minimum rule; two checks failed as expected (206 passed, 2 failed). The rule was restored before the accepted run. This deliberate failed run is not counted as a passing result; its log is `docs/evidence/test-run-password-mutation-2026-11-25.txt`.

## Browser acceptance and persistence

The clean local clone ran the publisher → student → publisher → student → administrator flow. Publisher Mariana created opportunity #8; student Ana applied; the publisher accepted; Ana saw the updated status; the administrator opened the global dashboard. The accepted application persisted in SQLite after navigation/restart, and SQLite integrity was OK. Full evidence: `docs/evidence/clean-clone-2026-12-02.txt` and `docs/evidence/screenshot-index.md`.

The browser checked the catalog at 1440×900, 1280×800, 768×1024 and 390×844 without horizontal overflow. Other screens were inspected at desktop size only. With HTTPS blocked, local CSS, JavaScript, and Tailwind assets returned 200; Google Fonts returned 503 and the local font fallback worked. The mobile menu opened at 390×844.

## Manual-case coverage and limitations

Twelve manual cases are recorded in `docs/manual-tests-revision-2.md`, including four negative cases. Authentic screenshots for major student, publisher, administrator, validation, and rejection screens are indexed in `docs/evidence/screenshot-index.md`. The latest fresh evidence is dated December 2.

The integration branch based on the canonical remote `develop` was freshly tested on December 2: 208 passed, 0 failed, with all 10 PHP files passing syntax validation. Exact logs are `docs/evidence/test-run-2026-12-02-integration.txt` and `docs/evidence/php-lint-2026-12-02-integration.txt`. Browser verification covered 20 screens at each of four required viewport sizes with zero horizontal overflow and no console/page errors; see `docs/responsive-verification.md`. Remote final-release clean-clone acceptance will be recorded after the release PR is merged. No formal load test or full accessibility audit was run. Physical devices were not used.
