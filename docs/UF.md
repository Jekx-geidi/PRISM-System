# User flows and state transitions
```mermaid
flowchart TD
 A[Register] --> B[Verify email] --> C[Staff residency verification] --> D[Resident home]
 D --> E[Submit certificate] --> F[Secretary review]
 F -->|Return| G[Needs correction] --> E
 F -->|Forward| H[Captain approval]
 H -->|Reject| I[Rejected]
 H -->|Approve| J[Approved] --> K[Secretary issues] --> L[Issued]
 L --> M[Revoked by captain]
 D --> N[Submit concern] --> O[Secretary triage] --> P[Assigned committee] --> Q[In progress] --> R[Resolved]
 D --> S[Ask AI] --> T[Policy and tool checks] --> U[Answer with sources or abstain]
```
Certificate states: submitted, needs_correction, under_review, approved, rejected, issued, revoked. Secretary moves submitted to under_review or needs_correction; resident resubmits needs_correction; captain moves under_review to approved/rejected; secretary issues approved; captain revokes issued with reason. Concern states: submitted, assigned, in_progress, resolved, rejected. Secretary assigns or rejects submitted; assigned councilor starts and resolves with note. Project states: planned, active, completed, cancelled; assigned councilor updates; completion requires progress 100. Announcement states: draft, published, archived; secretary drafts, captain publishes/archives. Every transition validates current state under row lock and records actor/time/reason. No silent deletion.
