# Release Test Matrix

Execution date: December 2, 2026. The official course guide confirms at least eight functional tests and three negative cases; coverage below exceeds that minimum.

## Automated coverage

| Area | Executed cases | Result | Evidence |
|---|---|---|---|
| Install and schema | Empty DB, v1→v2 migration, integrity and seed | Entire suite 208/208 | `docs/evidence/test-run-2026-12-02-final.txt` |
| Registration and authentication | Correct/incorrect password, session regeneration, invalid registration and submitted role | Pass | Integration suite |
| Profile and portfolio | Length limits, safe URL, XSS, CRUD, access to another user’s project | Pass | Integration suite |
| Catalog and filters | Search, literal SQL injection input, modality, technology, type and date | Pass | Suite and combined browser filter |
| Applications | Status, duplicate and two concurrent POSTs | Single row for same pair; pass | Integration suite |
| Expired/closed opportunity | Direct POST to expired and closed-with-future-date opportunities | Rejected; no row inserted | Integration suite |
| Publisher | Edit, close, candidates and ownership | Pass | Suite and browser screens |
| Administrator | Global read/manage and other-role restrictions | Pass | Suite and admin browser screen |
| Persistence | Actual restart of test server process | Rows remain; pass | Integration suite |
| Syntax | `php -l` over `app`, `public`, `tests` and `scripts` | All files pass | `docs/evidence/php-lint-2026-12-02-final.txt` |

## Fresh manual browser scenarios

| ID | Scenario / observed result | Status | Limitation |
|---|---|---|---|
| B-01 | Catalog home: six opportunities and closing-soon counter | VERIFIED | Synthetic local data |
| B-02 | Student login and profile/portfolio/applications navigation | VERIFIED | Synthetic account |
| B-03 | Profile and portfolio screens | VERIFIED | Desktop screenshot |
| B-04 | Combined catalog filters and detail screen | VERIFIED | Desktop workflow |
| B-05 | Student applies; tracking initially shows pending | VERIFIED | Synthetic opportunity |
| B-06 | Publisher creates opportunity #8 | VERIFIED | Persisted SQLite write |
| B-07 | Publisher views candidate and accepts application | VERIFIED | Owner account |
| B-08 | Student sees accepted status after navigation/restart | VERIFIED | SQLite persisted row |
| B-09 | Administrator accesses global dashboard | VERIFIED | Admin role |
| B-10 | Student direct admin route returns HTTP 403 | VERIFIED | Negative authorization case |
| B-11 | Application rejected for closed/expired opportunity | VERIFIED | No database row inserted |
| B-12 | HTTPS blocked; local styling and mobile menu remain functional | VERIFIED | Google Fonts fallback used |

Fresh workflow, data checks and screenshots: `docs/evidence/clean-clone-2026-12-02.txt`, `docs/evidence/browser-workflow-2026-12-02.md`, and `docs/evidence/screenshot-index.md`.

## Responsive coverage

| View | Catalog result | Other major screens |
|---|---|---|
| 1440×900 | Checked; no horizontal overflow | Screens captured/inspected |
| 1280×800 | Checked; no horizontal overflow | Not fully checked |
| 768×1024 | Checked; no horizontal overflow | Not fully checked |
| 390×844 | Checked; no horizontal overflow; menu opens | Not fully checked |

The final-review UX estimate is 3/5 until remaining screens receive tablet/mobile review.

## Reproduction commands

```sh
env TZ=UTC php tests/integration.php
find app public tests scripts -name '*.php' -print0 | xargs -0 -n1 php -l
```

These results are local-clone acceptance. Clean-clone verification from the published final PHP branch remains blocked because the named repository URL returns 404 and the accessible equivalent still has the Node.js implementation on `master`.
