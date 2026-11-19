# Manual browser checks — 19 Nov 2026

These checks used a separate SQLite database at /tmp/jobstart-manual-qa-20261119.sqlite on localhost port 3001. The regular data/jobstart.sqlite was not used. Test data was synthetic.

| ID | Action | Observed result | Status | Evidence |
| --- | --- | --- | --- | --- |
| M-01 | Open catalog, search JavaScript, open a seeded opportunity. | Search showed two matching opportunities; detail showed title, organization, skills, closing date, and application control. | Passed | [JavaScript search](02-busqueda-manual-aislada.png), [detail](03-detalle.png) |
| M-02 | Submit interest as the seeded synthetic student to “Visualiza los datos del campus”. | UI displayed “Tu interés quedó registrado.” | Passed | [Pending application after restart](07-postulacion-pendiente-persistida.png) |
| M-03 | Stop server and restart with the same JOBSTART_DB_PATH; sign in again and open Mis postulaciones. | The same application, message, and pending status appeared after restart. | Passed | [Persisted pending application](07-postulacion-pendiente-persistida.png) |
| M-04 | Open the already applied opportunity again as the student. | UI displayed “Ya enviaste tu interés” and directed the student to tracking; no second submission control was offered. | Passed | [Duplicate blocked in UI](06-postulacion-duplicada.png) |
| M-05 | Search for a unique unmatched term. | UI displayed “No encontramos coincidencias” and instructions to change or clear the search. | Passed | [Empty catalog](05-catalogo-sin-resultados.png) |
| M-06 | Reload profile after the restart and sign-in. | Seeded profile and projects were displayed. This confirms seeded profile data but does not test a profile edit across restart. | Passed, limited scope | [Profile after restart](08-perfil-tras-reinicio.png) |

Automated tests separately cover expired applications (T-06), cross-account profile isolation (T-13), publisher authorization (T-04/T-08), CSRF (T-11), and accepted-state persistence (T-09). Rejection-state transition and invalid-link rejection still need dedicated tests. No manual publisher-state transition was performed in this run.
