# Backend specification
Laravel modular monolith: app/Domain/{Identity,Registry,Certificates,Concerns,Council,Announcements,AI,Audit}; Controllers thin, Form Requests validate, Policies authorize, Actions own transactions, Jobs handle AI and notifications. Use session cookies, CSRF and same-origin Inertia. JSON endpoints below return data or errors; page routes in UIS render Inertia pages.
| Method / endpoint | Authorization / behavior |
|---|---|
| POST /register | Public, rate limited; resident only |
| POST /admin/users | Admin invites staff; no self escalation |
| PATCH /admin/users/{id} | Admin disables/assigns allowed roles; protect last admin |
| GET/POST /api/residents | Secretary only; paginated search/create |
| PATCH /api/residents/{id} | Secretary updates/verifies |
| GET /api/me | Authenticated own profile |
| GET/POST /api/certificate-requests | Resident own list/create; staff queue filtered by role |
| POST /api/certificate-requests/{id}/transition | Role and state rules in UF |
| GET /api/certificates/{id}/download | Owner or authorized secretary/captain; issued and not revoked |
| GET /verify/{token} | Public minimal validity, rate limited |
| GET/POST /api/concerns | Own resident list/create; secretary all; councilor assigned only; captain oversight |
| POST /api/concerns/{id}/transition | Secretary triage; assigned councilor progress/resolve |
| GET/POST /api/projects | Assigned councilor list/create; captain read all |
| PATCH /api/projects/{id} | Assigned councilor, version checked |
| GET/POST /api/announcements | Published read; secretary draft |
| POST /api/announcements/{id}/transition | Captain publish/archive |
| GET /api/notifications | Own only |
| POST /api/notifications/{id}/read | Own only |
| POST /api/ai/chat | Authenticated; scoped tools; rate limited |
| GET /api/insights | Captain all aggregates; secretary service/concern; councilor assigned committee |
| POST /api/insights/explain | Same scope; queue explanation |
| GET /api/ai/jobs/{id} | Own job only |

Mutations accept Idempotency-Key for create/transition; version for concurrent updates. 201 create, 200 success, 202 queued, 401 unauthenticated, 403 forbidden (404 for inaccessible object IDs), 409 stale state, 422 validation, 429 throttled, 503 unavailable. Error JSON: {message, errors, correlation_id}. Validate uploads JPEG/PNG <=5MB, inspect content and quarantine until scan passes. Use private download authorization. Certificate PDF generation must succeed before issued transition; cleanup orphan files on failure. Notifications dispatch after commit. No arbitrary SQL or unrestricted AI tools.
