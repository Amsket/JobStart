# Responsive Verification Report

## Execution record

- Date: December 2, 2026 (America/Mexico_City).
- Integrated source: feature branch based on remote `develop` at `797da3a6bb689a22ed616e458c6822d4baeaf2e7`, with the verified PHP candidate applied.
- Runtime: local PHP 8.6.0 server with isolated synthetic `storage/demo.sqlite`.
- Browser: Playwright Chromium through `playwright-cli`.
- Viewports: 1440×900, 1280×800, 768×1024, 390×844.
- Evidence: full-page authentic screenshots and machine-readable metrics in `docs/evidence/responsive/`.

## Results

Twenty public and role-specific screen routes were visited at all four sizes: 80 screen/viewport checks. All 80 reported document and body widths no larger than the viewport. There were no browser page errors or console errors. All routes rendered a visible main region and had no unexpected error or not-found title. Public navigation, filters, forms, publisher controls, candidate review and administrator controls remained present in the rendered page at all widths.

The mobile navigation menu was opened at 390×844 and the expanded state was captured separately. All measurements and per-screen element counts are recorded in `docs/evidence/responsive/metrics.json`.

## Screen coverage

| Role / area | Routes exercised at every viewport |
|---|---|
| Public | Login, registration, catalog, combined-filter catalog, opportunity details |
| Student | Profile, portfolio, application tracking, opportunity details |
| Publisher | Dashboard, organization profile, create opportunity, edit opportunity, candidate review, applicant profile |
| Administrator | Global dashboard, create opportunity, edit opportunity, candidate review, applicant profile |

The application includes responsive card-based management views rather than wide data tables. The review checked rendered controls, forms, viewport/document widths, navigation, screenshot layout, representative typography and spacing. The automated integration suite additionally verified the business actions and status transitions. No reproducible responsive defect was found, so no styling changes were necessary.

## Evidence index

`docs/evidence/responsive/` contains four full-page PNGs per route, a mobile-menu interaction capture, and the metrics JSON. Filenames use `<role>-<screen>-<viewport>.png`. Sampled visual inspection of all route groups at desktop, tablet and mobile showed no clipped content or horizontal page overflow.
