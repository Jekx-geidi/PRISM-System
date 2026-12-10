# User flows and state transitions
```mermaid
flowchart TD
 A[Register] --> B[Verify email] --> C[Staff residency verification] --> D[Resident home]
 D --> DI[Document Inquiry / More Services] --> E
 D --> BS[Book a Service] --> BK[Pick service, purpose, date, slot] --> BR[System routes to authorized free staff] --> BC[Confirmed with reference]
 D --> FB[File a Blotter]:::unavailable
 D --> RC[Report a Concern]:::unavailable
 D --> AN[Announcements]:::unavailable
 D --> MB[My Bookings]
 D --> AIH[Ask PRISMS AI]:::unavailable
 D --> E[Submit certificate] --> F[Secretary review]
 F -->|Return| G[Needs correction] --> E
 F -->|Forward| H[Captain approval]
 H -->|Reject| I[Rejected]
 H -->|Approve| J[Approved] --> K[Secretary issues] --> L[Issued]
 L --> M[Revoked by captain]
 D --> N[Submit concern] --> O[Secretary triage] --> P[Assigned committee] --> Q[In progress] --> R[Resolved]
 D --> S[Ask AI] --> T[Policy and tool checks] --> U[Answer with sources or abstain]
 classDef unavailable fill:#f3f4f6,stroke:#9ca3af,color:#4b5563;
```
Certificate states: submitted, needs_correction, under_review, approved, rejected, issued, revoked. Secretary moves submitted to under_review or needs_correction; resident resubmits needs_correction; captain moves under_review to approved/rejected; secretary issues approved; captain revokes issued with reason. Concern states: submitted, assigned, in_progress, resolved, rejected. Secretary assigns or rejects submitted; assigned councilor starts and resolves with note. Project states: planned, active, completed, cancelled; assigned councilor updates; completion requires progress 100. Announcement states: draft, published, archived; secretary drafts, captain publishes/archives. Appointment states: pending, confirmed, checked_in, in_service, completed, cancelled, no_show. Booking routes and confirms in one transaction (pending is reserved for a future manual-approval option). Assigned staff check in confirmed, start checked_in (in_service), complete in_service, or mark confirmed no_show after the start time; resident cancels own confirmed appointment before its start; staff/admin cancel with reason. Rescheduling moves starts_at/ends_at of a confirmed appointment through the same routing and conflict checks and is audited as appointment.rescheduled, not a status. Reassignment changes assigned staff only, never status. Every transition validates current state under row lock and records actor/time/reason. No silent deletion.
