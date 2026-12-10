# Security and privacy
Design against Philippine Data Privacy Act (RA 10173); this is not a compliance certification. Barangay must confirm lawful basis, controller/processor roles, privacy notice, retention, data subject request process, incident reporting and provider contracts before real data. Conduct privacy impact assessment.
| Threat | Control |
|---|---|
| IDOR / role escalation | Policies on every object and query; deny by default; negative tests |
| Account takeover | Verified email, staff MFA before pilot, throttling, secure reset, session revocation |
| CSRF/XSS | CSRF tokens, escaped React output, CSP, no unsafe HTML |
| File abuse | MIME inspection, size cap, malware quarantine, private storage |
| Data leakage via PWA | Network-only private routes, no sensitive browser cache |
| AI exfiltration | Allowlisted tools, scope checks, redaction, approved knowledge, no write access |
| Audit tampering | Append-only audit, restricted grants, monitoring |
| Loss of data | Encrypted backups, restore drills, least privilege |

Use TLS, secure HttpOnly SameSite cookies, secrets manager/environment variables, dependency scans and restricted production access. No shared staff accounts. Admin role alone grants account administration, not resident content, with one approved exception (v2.2, 2026-12-10): admin sees appointment data (resident name, service, time, purpose, assigned staff) to configure and reassign bookings, never registry or certificate content. Staff see only appointments assigned to them; slot listings never reveal staff identities. Multi-role grants require documented approval; councilor access limited to assigned committee. Log sensitive reads and all changes with correlation IDs. Establish incident response owner and escalation contacts before pilot.
