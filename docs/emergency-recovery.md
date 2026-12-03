# Demo Recovery Guide

## Start

From the repository root:

```sh
php scripts/reset-demo.php
JOBSTART_DB="$PWD/storage/demo.sqlite" php -S 127.0.0.1:8001 -t public public/router.php
```

Open `http://127.0.0.1:8001`. The reset seeds synthetic accounts, opportunities and applications. It targets only `storage/demo.sqlite`, ignores inherited `JOBSTART_DB`, and rejects symlink paths. It does not delete the ordinary `storage/jobstart.sqlite` database.

## No Internet

Essential styling and JavaScript are local. Tailwind CSS Browser is served from `public/assets/tailwind-browser-4.3.5.js`; Google Fonts is optional with a system-font fallback. The offline check blocked HTTPS in the final clean clone and confirmed the catalog and mobile menu remained styled/usable at 390×844.

## Port conflict

Use an alternate port consistently for the server and browser:

```sh
JOBSTART_DB="$PWD/storage/demo.sqlite" php -S 127.0.0.1:8012 -t public public/router.php
```

Then open `http://127.0.0.1:8012`.

## If a browser action is interrupted

Return to the catalog and sign in again if necessary. Confirmed writes remain in SQLite. If the demo data is inconsistent, stop PHP with Ctrl+C and rerun the bounded reset command. Do not remove directories or SQLite files outside `storage/demo.sqlite`.
