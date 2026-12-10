# Entity Relationship Diagram
```mermaid
erDiagram
 USERS ||--o| RESIDENTS : links
 HOUSEHOLDS ||--o{ RESIDENTS : contains
 USERS ||--o{ USER_ROLES : has
 ROLES ||--o{ USER_ROLES : grants
 COMMITTEES ||--o{ COMMITTEE_MEMBERS : has
 USERS ||--o{ COMMITTEE_MEMBERS : joins
 RESIDENTS ||--o{ CERTIFICATE_REQUESTS : submits
 CERTIFICATE_TYPES ||--o{ CERTIFICATE_REQUESTS : classifies
 CERTIFICATE_REQUESTS ||--o| CERTIFICATES : issues
 RESIDENTS ||--o{ CONCERNS : reports
 COMMITTEES o|--o{ CONCERNS : handles
 COMMITTEES ||--o{ PROJECTS : owns
 USERS ||--o{ ANNOUNCEMENTS : authors
 USERS ||--o{ NOTIFICATIONS : receives
 USERS ||--o{ AUDIT_EVENTS : performs
 USERS ||--o{ CHAT_SESSIONS : owns
 CHAT_SESSIONS ||--o{ CHAT_MESSAGES : contains
 KNOWLEDGE_DOCUMENTS ||--o{ KNOWLEDGE_CHUNKS : contains
 CONCERNS ||--o{ CONCERN_ATTACHMENTS : includes
 SERVICES ||--o{ STAFF_SERVICE_ASSIGNMENTS : authorizes
 USERS ||--o{ STAFF_SERVICE_ASSIGNMENTS : receives
 USERS ||--o{ STAFF_AVAILABILITY : defines
 USERS ||--o{ STAFF_UNAVAILABILITY : has
 RESIDENTS ||--o{ APPOINTMENTS : books
 SERVICES ||--o{ APPOINTMENTS : requested_for
 USERS ||--o{ APPOINTMENTS : handles
 APPOINTMENTS ||--o{ APPOINTMENT_REASSIGNMENTS : records
```
See Database.md for columns, constraints and lifecycle. Logical diagram; not generated from a live database.
