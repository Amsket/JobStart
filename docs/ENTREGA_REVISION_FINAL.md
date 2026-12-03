# JobStart — Final Technical Delivery Report

> **Final engineering report, based on the supplied official guide.** Academic requirements and final-review weights were checked against *Final Projects.pdf* (34 pages; SHA-256 `58ac2a802a329dfd52fd9892776dd2dce71c1dc62b35f50184fa5949171d68db`).

## Identification

| Field | Value |
|---|---|
| Project | JobStart |
| Course | Internet Applications |
| Student, student ID, instructor | To be completed with verified information; none has been invented |
| Technical review date | December 2, 2026 |
| Implementation reviewed | Native PHP, PDO, SQLite, HTML, CSS, and JavaScript |
| Working checkout | `JobStart-PHP`, branch `feature/rev2-validation-reliability` |
| Baseline commit | `9cc8dc47f517e17b494bf4b8170cb85c1fd0fd73` |
| Locally verified code candidate | `fa0333ef9700c2089c90ed094c2c71af7b3d774a` |
| Submission URL | `Amsket/Jobstart-PHP` returned 404; accessible equivalent `Amsket/JobStart` is private; see `release-verification.md` |

## Executive verdict

**NO-GO — RELEASE BLOCKERS REMAIN.** The local PHP application passed the documented engineering checks and was accepted from a separate local clone. The official guide requires the PHP implementation on the stable branch through the `release/1.0.0` workflow and `v1.0.0` tag; the currently published tag instead points to the obsolete Node.js implementation. The tag must not be moved without the owner’s explicit approval.

## Purpose and scope

JobStart connects students with internships, projects, community service, and volunteer opportunities. It supports student profiles and portfolios, opportunity publishing, applications, and status tracking. Hiring, payroll, salaries, and payments are outside the project scope.

## Implemented functionality

- **Students:** registration, authentication, profile editing, skills and professional links, portfolio CRUD, searchable and filterable opportunity catalog, applications, and status tracking.
- **Publishers:** organization profile, management of their own opportunities, candidate inspection, and application status updates.
- **Administrators:** global management of opportunities and applications.
- **Business and security controls:** server-side validation, role and ownership checks, CSRF tokens, parameterized PDO queries, HTML escaping, transactions, and SQLite constraints.
- **Demonstration support:** synthetic accounts and a bounded database reset command at `scripts/reset-demo.php`.

## Architecture and data

The application is a server-rendered PHP monolith. `public/router.php` serves local assets and forwards application routes; `public/index.php` dispatches pages and actions; `app/security.php` handles sessions, CSRF, authorization, and escaping; `app/domain.php` applies validation and business rules; `app/database.php` initializes and migrates SQLite; and `app/views.php` renders the interface. The schema and seed data are in `database/schema.sql` and `database/seed.sql`. The relationship diagram is in `docs/architecture.md`.

The main entities are users, student and publisher profiles, skills, professional links, portfolio projects, opportunities, and applications. Applications link a student to an opportunity, constrain the status, and use a composite uniqueness constraint to prevent duplicate applications.

## Security review

Passwords use `password_hash()` and `password_verify()`. POST forms validate CSRF tokens. SQL queries are parameterized, HTML output is escaped, and URLs are restricted to HTTP or HTTPS. Server-side authorization checks roles and resource ownership. Application submission rechecks the closing date and status inside a transaction; SQLite also enforces uniqueness. The focused review and its limitations are recorded in `docs/security-review.md`.

## Verification results

The integration suite passed **208 checks with 0 failures**. PHP syntax validation passed on **all 10 PHP files** under `app`, `public`, `tests`, and `scripts`. The same suite and lint passed from a separate local clone of code candidate `fa0333ef9700c2089c90ed094c2c71af7b3d774a`.

From that clone, the browser workflow covered all three roles: a publisher created opportunity #8, a student applied, the publisher accepted the application, the student observed the accepted status, and the administrator opened the global dashboard. SQLite integrity passed and the application row persisted as `accepted`. Browser captures and exact commands are indexed in `docs/evidence/clean-clone-2026-12-02.txt` and `docs/evidence/screenshot-index.md`.

The automated suite verifies rejection of closed or expired opportunities, cross-account ownership violations, and duplicate applications, including persistence checks. Captures are in `docs/evidence/screenshots/`. The catalog was checked at 1440×900, 1280×800, 768×1024, and 390×844 without horizontal overflow. Other views were inspected at desktop size; their tablet/mobile layouts and physical devices were not verified.

Environment and timed command records are in `docs/evidence/runtime-check-2026-12-02.txt`, `docs/evidence/test-run-2026-12-02-final.txt`, and `docs/evidence/php-lint-2026-12-02-final.txt`.

## Offline demonstration

Tailwind CSS Browser 4.3.5 is served from `public/assets`; Google Fonts is optional and has a system-font fallback. In the clean clone, all HTTPS requests were blocked. Local CSS, JavaScript, and Tailwind assets returned HTTP 200; the only external request was Google Fonts, which returned the expected HTTP 503. The mobile menu continued to work at 390×844 without horizontal overflow. See `docs/evidence/clean-clone-2026-12-02.txt` and the offline screenshots.

## Installation and demonstration data

Requirements are PHP with PDO SQLite and mbstring, plus a modern browser. No Node.js, npm, Composer, or framework is required. From the repository root:

```sh
php scripts/reset-demo.php
JOBSTART_DB="$PWD/storage/demo.sqlite" php -S 127.0.0.1:8001 -t public public/router.php
```

Open `http://127.0.0.1:8001`. The application initializes a new database on first access. `scripts/reset-demo.php` only targets `storage/demo.sqlite`, ignores inherited `JOBSTART_DB`, refuses symlinks, and creates the ignored `storage/` directory when needed. Synthetic demo accounts are listed in `README.md`.

## Git and release status

The checkout began clean on `feature/rev2-validation-reliability` with no configured remote. The local code candidate `fa0333ef9700c2089c90ed094c2c71af7b3d774a` was accepted from a separate local clone. Later local commits added acceptance evidence and release documentation. The current documentation commit is identified by Git history; the working tree is checked clean after those changes.

GitHub lookup found `Amsket/JobStart` as a private repository; authenticated access reported admin/push permission. The specified `Amsket/Jobstart-PHP` returned 404. In `Amsket/JobStart`, `develop` at `797da3a6bb689a22ed616e458c6822d4baeaf2e7` contains PHP; `master` at `e11bd1f4187244fa0fed46d1450b4caec9fa03d2` and annotated `v1.0.0` point to Node.js. `release/1.0.0` at `bf9fd36a5cf11ec7ae8aeb775221396b6f7097dd` is also from the Node line. Historical PRs #28–#30 merged PHP changes to develop; release PRs #16–#17 correspond to the Node release. The local PHP repository has unrelated Git ancestry from remote develop, so pushing it as a whole would be unsafe. No push, merge, visibility change, or tag movement was made.

## Academic compliance and estimated final-review score

The official guide confirms a 40-point final review (p. 10): MVP functionality 12, security and edge cases 7, responsive UX 5, documentation and installation 5, testing/corrections/evidence 5, and Git/release/demonstration 6. The course total is 100 points, but this report does not infer earlier evaluation grades or claim a professor’s awarded score.

The defensible engineering estimate is **32/40**: 12 MVP, 7 security, 3 responsive UX, 5 documentation, 5 testing/evidence, and 0 Git/release/demo. The conservative UX score reflects that the catalog was checked at four viewports while remaining screens were inspected only at desktop. The release category is 0 because the PHP implementation is not on stable master and the guide’s release PR/tag flow is unfinished; individual work is documented without inventing peer participation. Full requirement-level references and evidence are in `docs/requirements-traceability.md`.

The guide specifies the release flow `develop` → `release/1.0.0` → PR to `master` → `v1.0.0` tag on `master`, then release synchronization to develop (pp. 7–8). The existing published `v1.0.0` points to Node.js. Replacing or moving this published tag is destructive and is explicitly held for the owner’s approval. The remote PHP branch and this local checkout also have unrelated histories; no blind push or history rewrite was performed.

## Conclusion and remaining owner actions

The local PHP implementation is demonstrable, its documented automated checks pass, the clean-clone browser lifecycle succeeds, and essential styling works without external connectivity. It is **not yet an academic final release**. To close the release gates:

1. Approve or decline moving the published `v1.0.0` tag from the Node.js commit to the properly reviewed PHP release. The course guide explicitly requires this tag, and the conflicting published history cannot be rewritten without your approval.
2. Confirm `Amsket/JobStart` as the canonical submission repository (the named `Amsket/Jobstart-PHP` currently returns 404) and confirm instructor access.
3. After approval, prepare a remote-based release branch/PR, publish the release, and repeat clean-clone acceptance against the remote SHA.
4. Complete responsive review of the remaining screens; supply verified identity details only if required by the submission.

The detailed user manual, presentation guide, technical defense, emergency recovery steps, test matrix, and release evidence remain under `docs/`.
