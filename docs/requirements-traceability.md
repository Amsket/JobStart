# JobStart Final Release Requirements Traceability

## Source and scope

The authoritative source is *Final Projects.pdf*, “Guía de proyectos finales - Aplicaciones de Internet 2026,” 34 pages, supplied by the project owner on December 2, 2026. SHA-256: `58ac2a802a329dfd52fd9892776dd2dce71c1dc62b35f50184fa5949171d68db`. This matrix combines the general project, delivery, and evaluation rules (pp. 2, 6–10, 32–34) with the JobStart specification (pp. 30–31). Course instructions in the PDF are treated as requirements; the user’s release-engineering request is treated as the authorization and scope for this work.

Statuses: VERIFIED; IMPLEMENTED — VERIFICATION PENDING; PARTIALLY IMPLEMENTED; MISSING; NOT APPLICABLE; BLOCKED.

## Requirement matrix

| ID | Requirement | PDF page | Evaluation category | Implementation | Verification and evidence | Status | Remaining action |
|---|---|---:|---|---|---|---|---|
| G-01 | Use an allowed native stack: PHP 8.x, PDO/SQLite, HTML5, CSS and JavaScript; no backend/frontend framework requirement | 6 | MVP / technical compliance | PHP app, PDO, SQLite; no runtime package manager | Tag `v1.0.0`, README and GitHub clean clone at `154cad75b21fe87dc49fbfc557600fa1cb711aab` | VERIFIED | None |
| G-02 | Use sessions, password hashing, prepared SQL, output escaping and CSRF defenses | 6 | Security | `app/security.php`, `app/domain.php`, `app/database.php` | 208 integration checks; `docs/security-review.md` | VERIFIED | Formal penetration testing remains outside scope |
| G-03 | Protect SQLite data outside the public document root | 6 | Security | `storage/` database path and bounded reset utility | Clean clone and path/symlink checks; `docs/evidence/clean-clone-2026-12-02.txt` | VERIFIED | None locally |
| G-04 | Preserve required branch flow: feature PR to develop; `release/1.0.0` from develop; PR to master; tag `v1.0.0` on master; sync release fixes back to develop | 7–8 | Git, release and demonstration (6 points) | PHP integrated through PR #31; existing release branch advanced through PR #32; release merged into master through PR #33; original Node tag retained as legacy | GitHub refs and all three merged PRs in `docs/release-verification.md` | VERIFIED | No release-only code fixes existed; keep release changes synchronized via PR |
| G-05 | Revision 3 delivery checklist, including 8–10 minute demonstration and each member explaining their work | 8 | Git, release and demonstration | Solo-project guide and demo materials | `docs/demo-guide.md`; actual live presentation is scheduled for Dec 3, not yet performed | IMPLEMENTED — VERIFICATION PENDING | Owner presents the workflow and explains the individual work; do not claim peer contribution |
| G-06 | Final-review rubric totals 40 points with categories 12, 7, 5, 5, 5 and 6 | 9–10 | All final-review categories | Current assessed implementation | Score breakdown below; engineering evidence indexed in this repository | VERIFIED | Instructor determines awarded score; estimate is not a grade |
| J-01 | Student profile includes biography, technologies/skills and professional links | 30 | MVP functionality (12) | Student profile forms and persistence | Integration suite and profile screenshot in `docs/evidence/screenshots/` | VERIFIED | None |
| J-02 | Student portfolio supports project posts and evidence links | 30 | MVP functionality (12) | Portfolio CRUD and ownership validation | Suite and portfolio screenshots | VERIFIED | None |
| J-03 | Opportunity catalog exposes opportunities and closing dates | 30 | MVP functionality (12) | Catalog, detail view and SQLite dates | Suite, browser workflow and evidence index | VERIFIED | None |
| J-04 | Filter by technology/skill, opportunity type and date | 30 | MVP functionality (12) | Combined server-side filters | Suite and catalog browser workflow | VERIFIED | None |
| J-05 | Student submits an application and tracks its status | 30–31 | MVP functionality (12) | Pending, accepted and rejected statuses | Browser lifecycle; suite validates status persistence | VERIFIED | None |
| J-06 | Student and publisher/admin roles support the specified workflows | 30–31 | MVP functionality (12) | Student, publisher and administrator permissions | All three roles exercised from clean clone; evidence indexed | VERIFIED | None for tested local release |
| J-07 | Validate URLs, dates, and duplicate applications | 31 | Security / edge cases (7) | Server validation, close-date check, UNIQUE constraint | Positive and negative integration tests; `docs/test-matrix.md` | VERIFIED | None |
| J-08 | Reject expired/unavailable opportunity applications on the server | 31 | Security / edge cases (7) | Domain-level date/status checks and transaction | Negative tests verify rejection and absent row | VERIFIED | None |
| J-09 | Prevent one student from modifying another student’s profile | 31 | Security / edge cases (7) | Authenticated identity and ownership checks | Negative integration test verifies target remains unchanged | VERIFIED | None |
| J-10 | Prevent duplicate application by the same student to the same opportunity | 31 | Security / edge cases (7) | Composite uniqueness plus transactional handling | Negative and concurrency checks verify one row | VERIFIED | None |
| G-07 | Final report template covers objective, functionality, model, tests, GitHub work, risks, participation and demo | 32–33 | Documentation (5) | English report per owner instruction; Spanish academic release notes and user guides | `docs/ENTREGA_REVISION_FINAL.md`, `docs/RELEASE_1.0.0.md`, README and this matrix | VERIFIED | Student ID/instructor fields remain explicitly unfilled because those values were not supplied |
| G-08 | Provide at least eight functional tests and three negative cases; record fixes | 8–9, 32–33 | Testing and corrections (5) | Integration suite, manual cases and defect log | 208 checks; 12 manual cases; negative scenarios; `docs/test-results.md`, `docs/defect-resolution-log.md` | VERIFIED | None locally |
| G-09 | Demonstrate write persistence after refresh/restart, a validation error, and the GitHub workflow | 31, 33 | MVP / Git / demonstration | Remote-clone browser lifecycle and GitHub branch/PR/tag workflow | Tag-clone evidence records persistence after server restart, validation rejection, PR #31–#33 and tag | VERIFIED | Present these steps during the live review |
| G-10 | Keep synthetic demonstration data; do not expose secrets or real personal data | 8, 33 | Security / delivery | Synthetic seed accounts; ignored local database | Repository scan, README, seed files and `.gitignore` | VERIFIED | Keep future evidence synthetic |
| G-11 | No ZIP as a substitute for the required repository | 8 | Git / delivery | ZIP is a convenience backup only | Repository instructions and current package description | VERIFIED | The canonical private repository is published; instructor access remains an owner check |
| R-01 | Responsive behavior on representative screens | Course UX category p. 10; final acceptance request | Responsive UX (5) | Twenty public and role-specific screens tested at all four requested viewports | 80 browser checks, 81 genuine PNGs, zero horizontal overflow or browser errors; `docs/responsive-verification.md` | VERIFIED | None found in tested scope |
| R-02 | Essential styling and workflows work offline | User request | Demonstration resilience | Local Tailwind/JS/CSS; optional Google Fonts fallback | HTTPS blocked in clean-clone browser; local assets 200, mobile menu works | VERIFIED | None for current local demo |
| R-03 | Canonical remote repository contains PHP on stable branch and release tag | User request and guide pp. 7–8 | Release gate | `Amsket/JobStart` master and annotated `v1.0.0` point to the PHP release; original Node tag is preserved under `legacy-node-v1.0.0`, with its old docs/evidence in `docs/archive/legacy-node/` | Remote refs, merged PRs #31–#33 and release link; see release verification | VERIFIED | Owner to confirm instructor read access |
| R-04 | Clean-clone install, tests, representative workflow and exact SHA | User request | Reproducibility | Fresh GitHub clone from `v1.0.0` at `154cad75b21fe87dc49fbfc557600fa1cb711aab` | `docs/evidence/final-tag/` logs and browser captures | VERIFIED | None for tested source/tree |
| R-05 | Create authentic screenshots and evidence index | User request | Testing/evidence | Browser-generated screenshots indexed by requirement and test | `docs/evidence/screenshot-index.md`, `docs/evidence/screenshots/`, `docs/evidence/responsive/`, `docs/evidence/final-tag/` | VERIFIED | None |

## Confirmed final-review score estimate

The guide assigns a 40-point final review (p. 10):

| Category | Maximum | Defensible estimate | Basis |
|---|---:|---:|---|
| MVP functionality and persistence | 12 | 12 | Complete remote-tag three-role lifecycle and persisted state verified |
| Security and edge cases | 7 | 7 | Required negative scenarios, server-side checks, and data integrity verified |
| Responsive UX and states | 5 | 5 | Twenty screens across all roles checked at the four requested viewports; 80 checks and zero overflow/errors |
| Documentation and installation | 5 | 5 | Setup, architecture, user manual, tests, release status, limitations and synthetic accounts documented |
| Testing, corrections and evidence | 5 | 5 | 208 passing integration checks, 12 manual cases, negative tests, defect log and authentic captures |
| Git, release and demonstration | 6 | 4 | PHP release workflow and tag are verified; live demonstration is pending, and the individual project has no peer participation to claim |
| **Total** | **40** | **38** | Conservative engineering estimate; not a professor’s awarded grade |

The overall course is scored out of 100 (pp. 9–10). Earlier evaluations are outside this final-review estimate; no total course grade is inferred.
