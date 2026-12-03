# JobStart — Final Technical Delivery Report

**Report language:** English, per the owner’s explicit instruction. Product interface, academic release notes, and user-facing guides remain in professional Spanish.
**Review date:** December 2, 2026.
**Academic source:** *Final Projects.pdf*, “Guía de proyectos finales - Aplicaciones de Internet 2026,” 34 pages, SHA-256 `58ac2a802a329dfd52fd9892776dd2dce71c1dc62b35f50184fa5949171d68db`.

## Executive verdict

**CONDITIONAL GO — OWNER ACTION REQUIRED.** The PHP application is integrated into the canonical GitHub repository, the academic release flow is complete, and `v1.0.0` now points to the tested PHP commit on `master`. A fresh clone from the tag passed the application, test, syntax, browser-workflow, persistence, role-restriction, and offline checks. The repository is private, so instructor read access remains an owner check. The live presentation is scheduled for December 3 and has not yet been delivered.

## Identification

| Field | Value |
|---|---|
| Project | JobStart |
| Course | Internet Applications / Aplicaciones de Internet |
| Student, student ID, instructor | Not included here because the verified submission values were not supplied for this report |
| Canonical repository | [Amsket/JobStart](https://github.com/Amsket/JobStart) (private) |
| Release | [JobStart v1.0.0](https://github.com/Amsket/JobStart/releases/tag/v1.0.0) |
| Tested PHP release commit | `154cad75b21fe87dc49fbfc557600fa1cb711aab` |
| Runtime tested | PHP 8.6.0; SQLite 3.54.1; macOS arm64 |

## Objective and implemented scope

JobStart connects students with internships, projects, community service, and volunteer opportunities. Students can register and authenticate, manage their professional profile and portfolio, search/filter opportunities, submit applications, and track statuses. Publishers manage their own opportunities and review candidates. Administrators have global management access.

The application is a server-rendered PHP application using PDO and SQLite, HTML, CSS, and browser JavaScript. It does not require Node.js, npm, Composer, Firebase, or a backend framework. Tailwind CSS Browser 4.3.5 and its MIT license are included locally; Google Fonts is optional.

## Architecture and data

`public/router.php` serves local assets and routes application requests to `public/index.php`. The application uses `app/security.php` for sessions, CSRF, role authorization and output escaping; `app/domain.php` for validation and business rules; `app/database.php` for SQLite setup/migrations; and `app/views.php` for server-rendered views. Schema and synthetic seed data are in `database/schema.sql` and `database/seed.sql`. An entity relationship diagram and request lifecycle are in `docs/architecture.md`.

Core entities include users, student profiles, publisher profiles, skills, professional links, portfolio projects, opportunities, and applications. Applications link a student to an opportunity, constrain status values, and use a composite unique key to prevent duplicate applications.

## Security and data integrity

Observed controls include password hashing/verification, session ID regeneration at login, POST CSRF tokens, parameterized PDO queries, HTML output escaping, server-side URL/date/length validation, role and resource ownership checks, foreign keys, transactions, and duplicate prevention. Direct applications to expired or closed opportunities are rejected server-side. Cross-account profile/resource updates are denied. These required negative scenarios are included in the integration suite.

This is a focused academic review, not a formal penetration test. No load test or public production deployment was performed. Public deployment would need HTTPS and operational controls beyond the local demonstration.

## Fresh verification

Acceptance was performed from a new GitHub clone checked out directly at `v1.0.0` in `/tmp/jobstart-final-tag-acceptance-20261202`, separate from the development checkout.

| Check | Actual result |
|---|---|
| Tag/repository | `v1.0.0` resolved to PHP commit `154cad75b21fe87dc49fbfc557600fa1cb711aab` on `master` |
| Runtime | PHP 8.6.0, SQLite 3.54.1 |
| Demo initialization | Six synthetic accounts, seven opportunities, three seeded applications; SQLite integrity `ok` |
| Automated suite | `env TZ=UTC php tests/integration.php` — 208 passed, 0 failed |
| PHP syntax | `find app public tests scripts -name '*.php' -print0 | xargs -0 -n1 php -l` — all 10 files passed |
| Browser workflow | Publisher created opportunity #8; student applied; publisher accepted; student saw accepted status after restart; administrator opened dashboard |
| Security negative | Student direct admin request returned HTTP 403; expired/ownership/duplicate/CSRF cases passed in suite |
| Offline mode | With HTTPS blocked, local CSS/JavaScript/Tailwind remained available; mobile catalog at 390×844 had no horizontal overflow |
| Responsive sweep | 20 public and role-specific routes × four required viewport sizes = 80 checks; zero horizontal overflow and zero uncaught page/JavaScript errors |

A browser console message was logged for the deliberately denied HTTP 403 request. It was the expected authorization response, not an uncaught JavaScript error. Full logs and screenshots are in `docs/evidence/final-tag/`; responsive captures and metrics are in `docs/evidence/responsive/`.

## Academic rubric estimate

The guide assigns 40 points to the final review (pp. 9–10). This is an evidence-based engineering estimate, **not a teacher-awarded score**. The overall course is out of 100; earlier evaluations are not recalculated here.

| Category | Maximum | Defensible estimate | Evidence / limitation |
|---|---:|---:|---|
| MVP functionality and persistence | 12 | 12 | Full three-role workflow, real SQLite writes, restart persistence |
| Security and edge cases | 7 | 7 | Negative suite and direct authorization rejection |
| Responsive UX and states | 5 | 5 | 20 screens at four sizes; 80 checks, zero overflow |
| Documentation and reproducible installation | 5 | 5 | README, schema, installation, guides, synthetic accounts, known limits |
| Tests, corrections and evidence | 5 | 5 | 208 passing checks, at least eight functional cases, negative cases, logs and authentic screenshots |
| Release, PR, tag and collaborative demonstration | 6 | 4 | Required PR/release/tag flow is complete and demo guide exists; project is individual and the live presentation has not happened yet |
| **Estimated final review** | **40** | **38** | The instructor determines the awarded grade |

## Git and release history

The required Git flow is complete. PR #31 integrated the PHP application and evidence into `develop`; PR #32 advanced the existing `release/1.0.0` branch through a normal merge; PR #33 merged the PHP release into `master`. No branch was force-pushed or deleted.

The original annotated Node `v1.0.0` tag was preserved exactly under `legacy-node-v1.0.0`, still resolving to the original Node commit. After merging PHP to `master`, `v1.0.0` was updated using a guarded expected-old-tag lease. GitHub release notes transparently describe the correction; prior Node.js notes and evidence are preserved in [`docs/archive/legacy-node/`](archive/legacy-node/INDEX.md). The earlier GitHub release had no attached assets. No reviewers or collaboration history are invented.

Exact branch/tag state is recorded in `docs/release-verification.md` and is reported again after documentation follow-up merges.

## Known limitations and owner actions

- Confirm the instructor can read the private repository; the instructor identity/access was not supplied for direct permission verification.
- Deliver the prepared presentation live on December 3. No live performance or instructor grade is claimed in this report.
- No physical devices were used; viewport checks were browser emulation.
- No formal accessibility, load, or remote production test was performed.
- Add student ID/instructor information only if required and verified; this report does not fabricate them.

## Startup instructions

From the repository root:

```sh
php scripts/reset-demo.php
JOBSTART_DB="$PWD/storage/demo.sqlite" php -S 127.0.0.1:8001 -t public public/router.php
```

Open `http://127.0.0.1:8001`. Synthetic demonstration credentials are listed in `README.md`. The reset command only targets `storage/demo.sqlite`; it does not overwrite the usual application database.

## Deliverables

- Official-guide traceability: `docs/requirements-traceability.md`
- Architecture and data model: `docs/architecture.md`
- Release verification and refs: `docs/release-verification.md`
- Responsive verification: `docs/responsive-verification.md`
- User manual, presentation guide, technical defense and emergency recovery: `docs/user-manual.md`, `docs/demo-guide.md`, `docs/technical-defense.md`, `docs/emergency-recovery.md`
- Automated/manual test results and defects: `docs/test-results.md`, `docs/test-matrix.md`, `docs/defect-resolution-log.md`
- Authentic evidence: `docs/evidence/`
- Spanish academic release notes: `docs/RELEASE_1.0.0.md`
- PDF: `output/pdf/ENTREGA_REVISION_FINAL.pdf`
- Refreshed presentation backup: provided separately as `JobStart-PHP-presentacion-final-2026-12-02.zip`
