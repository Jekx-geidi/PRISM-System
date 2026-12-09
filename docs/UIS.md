# User Interface Specification
## Design tokens
Midnight #080F1E, primary #0369A1, accent #818CF8, surface #F8FAFC, text #0F172A, error #B91C1C. Use accessible contrast, 16px base text, 44px touch targets, 8px spacing grid, 12px cards. Never rely on color alone. Use system font. No official seal without permission.
## Screens
| Screen | Route | Content / actions |
|---|---|---|
| Login | /login | Email, password, reset, language |
| Register | /register | Name, email, password, privacy notice |
| Home | /home | Verification banner, services, requests, announcements |
| Profile | /profile | Own registry summary, correction request instructions |
| Certificates | /certificates | Own list, new request, status timeline, download if issued |
| Concerns | /concerns | Own reports, category, photo, status timeline |
| Staff registry | /staff/residents | Search, pagination, household link, verify account |
| Review queue | /staff/certificates | Filters, review, return, approve/issue by role |
| Triage | /staff/concerns | Assign committee, status, history |
| Council | /council/projects | Assigned projects, progress, due date |
| Announcements | /announcements | Published feed; staff draft/publish actions |
| AI | /ai | Chat, source chips, language, retry, disclaimer |
| Insights | /insights | Date filters, metric cards, chart, AI explanation |
| Admin | /admin/users | Invitations, role assignments, disable |
| Verify | /verify/{token} | Valid/revoked/not found, minimal metadata |

Resident bottom nav: Home, Services, Requests, AI, Profile. Staff nav: Home, Work, Insights, AI, More. Council nav: Home, Concerns, Projects, AI, More. Hide unavailable actions but enforce server policies. Every screen has loading, empty, error, forbidden and offline states. Forms show inline errors, preserve non-sensitive input during validation and confirm destructive actions.
## Wireframe (resident)
```text
[ PRISM             Notifications ]
[ Welcome / verification status   ]
[ Ask PRISM AI                    ]
[ Certificates ] [ Report concern ]
[ My requests: status + next step ]
[ Announcements                   ]
[ Home | Services | Requests | AI | Profile ]
```
