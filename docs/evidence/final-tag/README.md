# Final Tag Clean-Clone Evidence

This evidence was collected from a new clone of GitHub tag `v1.0.0` at commit `154cad75b21fe87dc49fbfc557600fa1cb711aab` on December 2, 2026. The clone followed the README reset/start instructions, then ran the exact commands below.

```sh
env TZ=UTC php tests/integration.php
find app public tests scripts -name '*.php' -print0 | xargs -0 -n1 php -l
```

Results: 208 passed, 0 failed; all 10 PHP files passed lint. Runtime: PHP 8.6.0, SQLite 3.54.1. Demo initialization created six synthetic accounts, seven opportunities, and three seed applications with `integrity_check=ok`.

`remote-browser-workflow-2026-12-02.json` records a publisher-created opportunity, student application, publisher acceptance, student tracking, admin dashboard, student admin denial (HTTP 403), and offline 390×844 metrics. The browser console recorded a “resource 403” message for that deliberate denial. No uncaught page error occurred. After restarting the PHP server, the student saw the accepted status and SQLite still reported integrity `ok`.

All screenshots are unedited browser captures. Demo data contains synthetic accounts and sample opportunities only.
