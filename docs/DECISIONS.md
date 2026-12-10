# Decisions and blockers
Confirmed from conversation: Project PRISM name; Paknaan only; mobile PWA; Laravel; resident, barangay and councilor scope; AI analyzer and chatbot.
Proposed decisions: React/Inertia, PostgreSQL, single deployment, staff verification, secretary/captain certificate workflow, offline shell only, no finance/VMS in MVP, no city admin.
Confirmed by project owner 2026-12-10: PRISMS Service Booking & Staff Assignment v2.2 is in scope (R13–R16); booking coexists with the R03 certificate workflow; any non-resident role (admin, captain, secretary, councilor) can be assigned services, no new staff role; Blotter Extract and CFA stay disabled (blotter deferred); fees display-only; admin may view appointment data (SECURITY.md exception); database hosted on Supabase (Session pooler, PostgreSQL 17), synthetic data only.
Proposed implementation decisions (v2.2): lowest same-day load routing; status history via audit_events instead of a separate history table; rescheduling is an audited move, not a status; UUID keys per schema contract instead of the v2.2 sketch's bigint.
| Open decision | Owner to confirm | Blocking |
|---|---|---|
| Official certificate types, requirements, fees, signatures and electronic release | Captain/secretary | Real issuance |
| Residency verification evidence and correction process | Secretary | Real onboarding |
| Committee assignments and authority | Captain/council | Real workflow |
| Privacy notice, retention, lawful basis, data rights and AI provider terms | Designated privacy reviewer | Real data/provider |
| Hosting budget, domain, backup owner and incident contacts | Sponsor | Production |
| Approved public knowledge and translations | Secretary | Public AI |
| Service catalog (9 services), per-service requirements, fees, durations, office hours, breaks, holidays and staff assignments | Captain/secretary | Real booking |
| Blotter Extract and CFA eligibility, confidentiality and authorized personnel | Captain/Lupon | Enabling those services |
| Branding and official adoption | Barangay leadership | Public launch |

No stakeholder interviews, legal review, live system tests or official approval performed for this package.
