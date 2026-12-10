# Implementation plan
| Milestone | Deliverables | Exit gate |
|---|---|---|
| M0 | Repo bootstrap, version pinning, Docker local DB, CI | Build and test baseline |
| M1 | Auth, roles, registry, audit, mobile shell | R01/R02/R09/R10 tests |
| M2 | Certificates, PDF, verification, notifications | R03/R11/R12 tests |
| M3 | Concerns, committees, projects, announcements | R04/R05/R06 tests |
| M4 | AI tools, knowledge, chatbot, metrics | R07/R08 tests and adversarial fixtures |
| B1 | Service catalog, staff-service assignments, staff availability/unavailability, office closures (admin UI) | R13/R14 tests |
| B2 | Resident booking, slot engine, routing, overlap prevention, My Bookings, notifications | R15 tests incl. concurrency |
| B3 | Staff schedule/dashboard, check-in to completion, walk-ins, admin reassignment | R16 tests |
| M5 | Accessibility, security, restore drill, UAT | All must requirements pass; stakeholder approval |

B1–B3 (v2.2, approved 2026-12-10) follow M1 and may run before or alongside M2; booking demand analytics join M4. Suggested 8–12 weeks for small team, not commitment. Implement vertical slices with migrations, policies, UI and tests. Keep PROGRESS.md updated. Do not add deferred modules without change approval. Before production, resolve all blocking decisions.
