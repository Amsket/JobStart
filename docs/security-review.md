# Security and Data Integrity Review

## Scope

Local review of the PHP code and integration suite at baseline commit `9cc8dc47f517e17b494bf4b8170cb85c1fd0fd73`, followed by local offline-demo and release-support changes. No production environment was tested. This is a focused academic review, not a formal penetration test. The official requirements are now reconciled in `docs/requirements-traceability.md`.

## Controls observed

| Control | Implementation | Local verification |
|---|---|---|
| Passwords | `password_hash()` and `password_verify()` | Correct/incorrect authentication in suite and browser |
| SQL | PDO prepared statements, parameters and transactions | Search injection does not broaden results; integrity tests |
| XSS | HTML escaping through `h()` / `htmlspecialchars()` and restricted URL scheme | Stored input and `javascript:` URLs covered in suite |
| CSRF | Token on POST forms; missing token rejected | HTTP 419 in suite |
| Sessions | Strict mode, cookies only, HttpOnly, SameSite=Lax; session ID regenerated on login | Suite compares IDs and verifies cookie flags |
| Roles and ownership | Server-side authorization for student, publisher and admin | Cross-account requests return 403/404; other users’ records remain unchanged |
| Duplicates | Immediate transaction plus `UNIQUE(student_id, opportunity_id)` | Repeated and concurrent POSTs leave one row |
| Expiry/closure | Server-side date/status check inside application operation | Direct POST to expired/closed opportunity inserts no row |
| Integrity | Foreign keys enabled, constraints, indexes and `integrity_check` | Install and account lifecycle suite |
| Errors | Domain messages without stack traces in pages | Validation messages compared in suite; production log review not performed |
| Local data | SQLite is outside `public/`; demo DB ignored by Git | Router, `.gitignore` and schema review |

## Result

The local automated review found no reproducible defect in the tested scenarios. The December 2, 2026 run reported 208 passed and 0 failed, including expiry/closure, cross-account access, XSS, CSRF, duplicate and concurrency cases. Runtime: PHP 8.6.0 and SQLite 3.54.1. The full run is `docs/evidence/test-run-2026-12-02-final.txt`.

## Limitations

- There is no general brute-force protection, rate limiting, or password recovery; these were not present as user-facing features.
- The `Secure` cookie flag depends on HTTPS. The local presentation server uses HTTP and is not a public production configuration.
- Google Fonts remains external but optional; local system fonts are used as fallback.
- No remote deployment dynamic test or external security scanner was run.
- The final PHP release has not been published to a stable remote branch; remote release security verification remains blocked.
