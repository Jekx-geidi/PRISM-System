# PostgreSQL schema contract
Use UUID primary keys, timestamptz created_at/updated_at unless append-only, foreign keys RESTRICT by default. No tenant_id: single Paknaan deployment. Laravel migrations are authoritative after implementation.
| Table | Columns beyond id/timestamps |
|---|---|
| users | name, email unique normalized, password hash, email_verified_at nullable, disabled_at nullable |
| roles | name unique (admin,captain,secretary,councilor,resident) |
| user_roles | user_id FK, role_id FK, unique pair |
| households | reference unique, purok, address |
| residents | user_id nullable unique FK, household_id nullable FK, reference unique, given_name, family_name, birth_date nullable, residency_status pending/verified/rejected, verified_by nullable FK users, verified_at nullable |
| committees | name unique, description |
| committee_members | committee_id FK, user_id FK, unique pair |
| certificate_types | name unique, requirements_text, active boolean, template_version |
| certificate_requests | resident_id FK, certificate_type_id FK, purpose, status, reason nullable, version integer default 1 |
| certificates | request_id unique FK, serial unique, token_hash unique, storage_key, issued_by FK users, issued_at, revoked_at nullable, revoked_reason nullable |
| concerns | resident_id FK, committee_id nullable FK, category, description, location_text nullable, status, resolution_note nullable, version integer |
| concern_attachments | concern_id FK, storage_key unique, mime, size_bytes, scan_status |
| projects | committee_id FK, title, description, status, progress integer 0–100, due_date nullable, version integer |
| announcements | author_id FK users, title, body, status, published_at nullable |
| notifications | user_id FK, type, resource_type, resource_id, read_at nullable |
| audit_events | actor_id nullable FK users, action, resource_type, resource_id, from_status nullable, to_status nullable, reason_code nullable, correlation_id, created_at |
| knowledge_documents | title, body, version, status draft/approved/archived, approved_by nullable FK users, approved_at nullable |
| knowledge_chunks | document_id FK, ordinal, text, embedding nullable (dimension selected with provider), unique document_id/ordinal |
| chat_sessions | user_id FK, language, expires_at |
| chat_messages | session_id FK, role user/assistant, redacted_text, citations JSONB, created_at |
| services | code unique (SVC-001…), name unique, description, requirements_text, fee_text nullable (display only), duration_minutes 15/30/60, active boolean, sort_order |
| staff_service_assignments | staff_id FK users, service_id FK, assigned_by FK users, active boolean, unique staff_id/service_id; staff_id must hold a non-resident role |
| staff_availability | staff_id FK users, day_of_week 1–7 (ISO, Asia/Manila), start_time, end_time, check start<end; several rows per day express breaks |
| staff_unavailability | staff_id FK users, starts_at, ends_at, reason, created_by FK users, check starts_at<ends_at |
| office_closures | date unique, reason |
| appointments | reference unique (BK- + 8 random characters, non-sequential like other references), resident_id FK, service_id FK, assigned_staff_id FK users, booked_by FK users, starts_at, ends_at, purpose, status pending/confirmed/checked_in/in_service/completed/cancelled/no_show, walk_in boolean, cancel_reason nullable, version integer |
| appointment_reassignments | appointment_id FK, previous_staff_id FK users, new_staff_id FK users, reassigned_by FK users, reason, created_at (append-only) |
| idempotency_keys | user_id FK, route, key, request_hash, response_reference, expires_at, unique user_id/route/key |

Index foreign keys, status+created_at for queues, committee_id+status, resident_id+created_at, audit resource_type/resource_id, notifications user_id/read_at. Use check constraints for states and progress. Appointments: btree_gist exclusion constraint on (assigned_staff_id =, tstzrange(starts_at, ends_at) &&) for statuses pending/confirmed/checked_in/in_service, so overlaps are impossible even under concurrent booking; index assigned_staff_id+starts_at, resident_id+starts_at, service_id+starts_at. Appointment status history lives in audit_events; reassignments also in appointment_reassignments. Enforce project completed => progress=100; certificates issued only via transaction. Public verification uses SHA-256 of high entropy random token, never sequential ID. Store file keys privately. Audit append-only with restricted DB grants; never log raw descriptions or secrets. Retention periods require approval; chat default proposed 30 days, configurable; no automated deletion of official records without approved schedule. Backups encrypted and restore tested. Seed only fictional residents and committees.
