# Product Requirements Document
## MVP scope and acceptance
| ID | Priority | Requirement | Acceptance |
|---|---|---|---|
| R01 | Must | Account and role management | Resident verifies email and awaits staff residency verification; staff invited; disabled accounts lose access |
| R02 | Must | Resident and household registry | Secretary creates/searches records and links households; resident sees own profile only |
| R03 | Must | Certificate requests | Verified resident submits type/purpose; secretary reviews; captain approves; secretary issues PDF only after approval |
| R04 | Must | Community concerns | Resident submits category, description and optional photo; secretary triages and assigns committee; assigned councilor resolves; resident sees own status |
| R05 | Must | Council projects | Assigned councilor creates and updates committee projects; captain views all; status and progress tracked |
| R06 | Must | Announcements | Secretary drafts; captain publishes; residents see published content only |
| R07 | Must | AI chatbot | Cebuano, Filipino, English; approved knowledge citations; own request lookup; abstains on missing evidence |
| R08 | Must | AI analyzer | Authorized aggregate concern, service and project metrics; deterministic counts; AI explains with source and date |
| R09 | Must | Mobile PWA | Installable HTTPS app; accessible navigation; offline shell only; mutations blocked offline |
| R10 | Must | Audit and privacy | Sensitive access and mutations logged; no unauthorized record access; private attachments |
| R11 | Must | Document verification | Random public token returns minimal validity status; revoked documents invalid |
| R12 | Must | Notifications | In-app notifications for status changes; no sensitive payloads in external channels |
| R13 | Must | Service catalog and staff assignment (v2.2) | Admin configures document services (description, requirements, display-only fee, duration, active) and assigns any staff user (admin, captain, secretary, councilor) to many services; assignment never grants signing authority |
| R14 | Must | Staff availability (v2.2) | Admin sets weekly working hours (breaks = gaps), unavailability ranges and office closures; absent staff receive no new appointments |
| R15 | Must | Appointment booking and routing (v2.2) | Verified resident picks service, purpose, date and offered slot; system assigns an authorized available staff member with the lowest booked load that day; no overlapping appointments per staff even across services; services with no assigned staff cannot be booked; reference number issued |
| R16 | Must | Appointment handling and reassignment (v2.2) | Assigned staff see own schedule, check in, serve, complete, cancel or mark no-show, register walk-ins; admin reassigns only to authorized, free staff with reason; every change audited and both parties notified |

Booking (R13–R16) adds a scheduled visit to the barangay hall; it coexists with and does not replace the R03 certificate approval and issuance workflow. Source: "PRISMS Service Booking & Staff Assignment PRD v2.2", approved by the project owner 2026-12-10; catalog, requirements, office hours and durations remain subject to Barangay Paknaan validation (DECISIONS.md).

## Deferred
Finance, payments (booking fees are display-only), blotter/Lupon (including the Blotter Extract and Certificate to File Action services, which stay disabled), automatic application of AI staffing suggestions, digital IDs, VMS, GIS, OCR, social/health records, push notifications, offline sensitive writes and city administration.

## Resident home shortcuts

The resident home uses functionality-first shortcuts: Book a Service, Document Inquiry, File a Blotter, Report a Concern, Announcements, My Bookings, Ask PRISMS AI, and More Services. Certificate types belong inside the service catalog, not the primary shortcut grid. Appointment booking, blotter intake, reporting, announcements, booking history, AI, and verified emergency hotlines require their corresponding backend capability before they can be enabled. Emergency Assistance must never imply monitored dispatch; show direct calling options only for verified numbers.
## Nonfunctional targets (proposed)
WCAG 2.2 AA design target; 360px mobile layout; p95 ordinary API response under 1s at 20 concurrent synthetic users; AI timeout 30s with fallback; daily backups, RPO 24h/RTO 8h subject to restore drill. All timestamps UTC, display Asia/Manila. No real data until privacy and issuance approval.
