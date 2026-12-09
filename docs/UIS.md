# PRISMS interface specification

## Resident portal

The public resident experience uses a dedicated `ResidentLayout`, separate from the staff, Councilor, and Super Admin shells. It uses a soft-white surface, forest-green brand color, rounded cards, subtle shadows, and Nunito Sans. Light mode is the default and the appearance control keeps optional dark mode available.

Desktop content is centered at approximately 1200px with a top navigation. Mobile uses a fixed, safe-area-aware bottom navigation: Home, Bookings, Reports, AI Chat, Account. Each control has a 44px minimum touch target and semantic labels.

The resident home contains a greeting, unavailable-safe service search, an approved Barangay Paknaan hall image with low opacity and a left-to-right forest-green fade, a four-column service grid, quick actions, upcoming appointments, and one unified announcements module. Service appointment, reporting, and AI controls remain visibly unavailable until their backend workflows are implemented; they must never fall back to legacy certificate processing.

Service labels: Barangay Clearance, Certificate of Residency, Certificate of Indigency, Barangay ID, Business Clearance, First-Time Jobseeker, Blotter Booking, and More Services. Blotter Booking must remain a confidential appointment workflow when implemented. Existing `/services` and `/certificates` routes are legacy document-request flows and are displayed only as historical document requests, not public booking entry points.

## Public landing page

The unauthenticated `/` page uses the dedicated `PublicLayout`, never an administrative or resident shell. It contains a slim location bar, sticky public navigation, split hero with a representative resident-app phone preview, service discovery, platform benefits, onboarding steps, AI demonstration, PWA explanation, and footer. Public service cards send visitors to registration because booking needs sign-in and resident verification. The announcements area remains a single module and shows a truthful empty state until a published-announcements backend exists. Supplied community photos are labelled as community imagery, not fabricated announcement records.

## Administrative screens

Administrative layouts remain unchanged and retain their role-specific navigation and authorization boundaries.

## Screen inventory

| Screen | Route | Content / actions |
|---|---|---|
| Login | /login | Email, password, reset, language |
| Register | /register | Name, email, password, privacy notice |
| Home | /home | Greeting, verification banner, appointment-safe services, history, announcements |
| Profile | /profile | Own registry summary, correction request instructions |
| Certificates | /certificates | Existing legacy document request history and status |
| Staff registry | /staff/residents | Search, pagination, household link, verify account |
| Review queue | /staff/certificates | Filters, review, return, approve/issue by role |
| Council | /council/projects | Assigned projects, progress, due date |
| Admin | /admin/users | Invitations, role assignments, disable |

Every screen has loading, empty, error, forbidden and offline states. Forms show inline errors, preserve non-sensitive input during validation and confirm destructive actions.

## Resident wireframe

```text
[ Paknaan PRISMS  Desktop nav  Bell  Account ]
[ Greeting / residency verification                 ]
[ Service search (unavailable until booking exists) ]
[ Barangay hall hero image, green left fade          ]
[ Services: four-column icon grid                    ]
[ Quick actions | Upcoming appointments              ]
[ Unified announcements                              ]
[ Home | Bookings | Reports | AI Chat | Account ]
```
