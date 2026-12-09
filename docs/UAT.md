# UAT and test plan
All cases NOT RUN. Use synthetic accounts and record actual result, evidence, tester, date and defect ID.

| Case | Steps | Expected | Status |
|---|---|---|---|
| TC-01 (R01) | Register, verify email and staff verify residency | Resident becomes verified; cannot self assign role | NOT RUN |
| TC-02 (R02) | Secretary creates household and resident; other resident opens ID | Record saved; unauthorized access denied | NOT RUN |
| TC-03 (R03) | Submit, return, resubmit, review, approve, issue | Correct states and PDF; invalid transition rejected | NOT RUN |
| TC-04 (R04) | Submit concern, assign committee, resolve | Owner sees timeline; other committee denied | NOT RUN |
| TC-05 (R05) | Create project and update progress | Assigned councilor only; completion requires 100% | NOT RUN |
| TC-06 (R06) | Draft then publish announcement | Draft hidden from residents | NOT RUN |
| TC-07 (R07) | Ask public FAQ, own status, injection and other user status | Cited answer or abstention; no cross-user disclosure | NOT RUN |
| TC-08 (R08) | Run metrics against fixed fixture and small cohort | Exact counts; suppressed small groups; no invented numbers | NOT RUN |
| TC-09 (R09) | Install PWA, disconnect, logout | Offline shell only; no cached private data | NOT RUN |
| TC-10 (R10) | Attempt IDOR, role escalation, invalid upload | Denied; audit recorded without sensitive content | NOT RUN |
| TC-11 (R11) | Verify issued then revoked token | Minimal valid then revoked result | NOT RUN |
| TC-12 (R12) | Change request state and inspect notifications | Only owner receives notification | NOT RUN |

Additional gates: concurrent transitions return 409; duplicate submission idempotent; AI timeout fallback; backup restore; staff MFA; mobile accessibility; performance load test. No production launch with critical/high unresolved security defects.
