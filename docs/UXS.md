# User Experience Specification
Design for low bandwidth, older users and first-time smartphone users. Use plain Cebuano/Filipino/English labels, persistent language selection, explicit next steps and no jargon. Do not promise emergency response; display approved hotline information only.
## Journeys
Resident: register → verify email → staff verifies residency → choose service → submit → track → collect/download. Pending verification explains how to contact staff. Secretary: review queue → inspect requirements → return with reason or forward → issue after approval. Councilor: assigned concerns → update progress → resolve with explanation; project progress and due dates. Captain: approval queue → review evidence → approve or reject; insights with date and source. Admin: invite staff → assign role → audit.
## Interaction rules
No optimistic success for server mutations. Disable duplicate submit, use idempotency key, show confirmation and reference. Offline shell displays clear banner; do not persist personal data or drafts. AI response shows source, freshness, limitations and route to human help. Keyboard navigation, screen reader labels, focus management and reduced motion required.

## Resident home shortcut behavior

Use a four-column mobile-first shortcut grid with concise labels. Document Inquiry and More Services open the existing document-service catalog. Book a Service, File a Blotter, Report a Concern, Announcements, My Bookings, and Ask PRISMS AI are disabled with a clear explanation until their workflows are available. Emergency Assistance is informational until verified numbers are configured; it must not claim emergency dispatch or expose unverified contacts.
## Usability validation
Recruit representative residents and staff with consent; use synthetic accounts. Observe registration, request, triage and AI question. Record completion, time, errors and feedback; target 80% unassisted completion, not a claimed result.
