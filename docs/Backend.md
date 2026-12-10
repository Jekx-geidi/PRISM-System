# Backend specification
Laravel modular monolith: app/Domain/{Identity,Registry,Certificates,Concerns,Council,Announcements,Booking,AI,Audit}; Controllers thin, Form Requests validate, Policies authorize, Actions own transactions, Jobs handle AI and notifications. Use session cookies, CSRF and same-origin Inertia. JSON endpoints below return data or errors; page routes in UIS render Inertia pages.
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
| GET/POST /admin/services, PATCH /admin/services/{id} | Admin only; catalog CRUD; deactivate instead of delete |
| PUT /admin/services/{id}/staff | Admin only; replace assignment set; only users with a non-resident role; audited |
| GET/PUT /admin/staff/{id}/availability, POST/DELETE /admin/staff/{id}/unavailability | Admin only; audited |
| GET/POST/DELETE /admin/office-closures | Admin only |
| GET /api/services | Authenticated; active services with bookable flag (false when no active assigned staff) |
| GET /api/services/{id}/slots?date= | Authenticated; free slots only, never staff identities |
| GET/POST /api/appointments | Resident own list/create (verified only); staff own assigned; admin all; staff/admin create walk-in for a resident |
| POST /api/appointments/{id}/transition | Assigned staff (or admin): check_in, start, complete, no_show; resident or staff/admin: cancel with reason; state rules in UF |
| POST /api/appointments/{id}/reassign | Admin only; target must be actively assigned, available and free; reason required; transaction |
| GET /api/notifications | Own only |
| POST /api/notifications/{id}/read | Own only |
| POST /api/ai/chat | Authenticated; scoped tools; rate limited |
| GET /api/insights | Captain all aggregates; secretary service/concern; councilor assigned committee |
| POST /api/insights/explain | Same scope; queue explanation |
| GET /api/ai/jobs/{id} | Own job only |

Mutations accept Idempotency-Key for create/transition; version for concurrent updates. 201 create, 200 success, 202 queued, 401 unauthenticated, 403 forbidden (404 for inaccessible object IDs), 409 stale state, 422 validation, 429 throttled, 503 unavailable. Error JSON: {message, errors, correlation_id}. Validate uploads JPEG/PNG <=5MB, inspect content and quarantine until scan passes. Use private download authorization. Certificate PDF generation must succeed before issued transition; cleanup orphan files on failure. Notifications dispatch after commit. No arbitrary SQL or unrestricted AI tools. Booking: an Action locks candidate staff rows (SELECT … FOR UPDATE, in user id order), picks the eligible staff with the fewest active appointments that day (tie: fewest that week, then id) and inserts inside one transaction; the exclusion constraint is the final guard and a conflict returns 409 with alternative slots. Slot listing and booking share one availability service.
