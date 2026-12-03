# Repository and Release Verification

## Local baseline — December 2, 2026

| Field | Observed |
|---|---|
| Checkout | `JobStart-PHP` |
| Active branch | `feature/rev2-validation-reliability` |
| Baseline commit | `9cc8dc47f517e17b494bf4b8170cb85c1fd0fd73` |
| Initial working tree | Clean |
| Configured remotes | None |
| Local tags | None |
| Existing development database | `storage/jobstart.sqlite`, ignored and preserved |
| Verified code candidate | `fa0333ef9700c2089c90ed094c2c71af7b3d774a` |
| Final local package HEAD before official-guide report update | `4e328d94a2bd1d7d12cd9db9331f9278969afd04` |

## Remote repositories and refs

- `Amsket/Jobstart-PHP` returned 404 through the authenticated GitHub lookup. The requested destination is not currently available.
- `Amsket/JobStart` is private and accessible to the authenticated owner account. GitHub permission information reports admin/push capability.
- Remote `develop` points to `797da3a6bb689a22ed616e458c6822d4baeaf2e7`; it contains the PHP/SQLite implementation. PRs #28–#30 merged PHP migration, review evidence, and traceability work into this branch.
- Remote `master` points to `e11bd1f4187244fa0fed46d1450b4caec9fa03d2`; its README and package files identify the Node.js/npm implementation.
- Annotated `v1.0.0` peels to the same Node.js commit `e11bd1f4187244fa0fed46d1450b4caec9fa03d2`.
- Remote `release/1.0.0` points to `bf9fd36a5cf11ec7ae8aeb775221396b6f7097dd` and is also from the old Node release line.
- Historical PRs #16 and #17 created/synchronized the Node release; they do not represent a PHP release. No open PHP release PR was found.
- The neighboring `../JobStart` working directory points to `Amsket/JobStart-Firebase`; it is not the intended PHP checkout.

## Required academic release process

The supplied official guide (pp. 7–8) requires feature branches to integrate through PRs into `develop`, then `release/1.0.0` to merge to `master`, with `v1.0.0` tagged on `master`; release corrections must sync back to develop. The existing published tag conflicts with the current PHP implementation. The guide’s exact tag requirement and the published Node tag make replacement a destructive operation. No tag movement or deletion has been performed. Owner approval is required before that operation.

The local candidate and remote `develop` have unrelated Git roots (`9c8dc47…` local versus `5160bb1…` remote) and no merge base. Their tree layouts differ. A whole-branch push or merge could overwrite remote documentation/evidence and is unsafe. No push, merge, or PR was made. A safe release must be constructed from the remote PHP baseline using a targeted, reviewed change set, followed by a fresh remote clone.

## Release gates

| Gate | Status | Evidence or reason |
|---|---|---|
| Initial local user changes preserved | VERIFIED | Initial clean tree; ignored development DB preserved |
| Local PHP candidate tests and syntax | VERIFIED | See `docs/test-results.md` and `docs/evidence/` |
| Official guide and rubric reconciled | VERIFIED | Supplied 34-page PDF; `docs/requirements-traceability.md` |
| Canonical URL resolved | BLOCKED | Named `Amsket/Jobstart-PHP` returned 404; owner must confirm alternate repository |
| PHP on stable/default branch | FAILED | `Amsket/JobStart/master` is Node.js |
| Correct PHP release tag | BLOCKED | Published `v1.0.0` is Node.js; explicit owner approval required to move it |
| PHP release PR | BLOCKED | No remote-based release branch/PR exists; histories are unrelated |
| Local clean-clone acceptance | VERIFIED | Code SHA `fa0333ef9700c2089c90ed094c2c71af7b3d774a`; lifecycle, offline, suite, lint, persistence |
| Clean clone from final remote URL | BLOCKED | No PHP release URL/branch is published |
| Instructor access | BLOCKED | Private repository; access for the instructor was not verified |
| Final working tree | VERIFIED locally | Check `git status --short --branch` after documentation commit |

## Historical pull requests

- [PR #28 — PHP migration](https://github.com/Amsket/JobStart/pull/28)
- [PR #29 — review evidence](https://github.com/Amsket/JobStart/pull/29)
- [PR #30 — traceability](https://github.com/Amsket/JobStart/pull/30)

These are genuine historical PRs merged to develop. They do not establish a final PHP release, professor access, or peer review of this current candidate.
