# Frontend implementation
React + TypeScript + Inertia + Tailwind; use Laravel-supported starter kit and compatible PWA tooling. Structure resources/js/{Pages,Layouts,Components,Features,Hooks,lib,locales}. `ResidentLayout` wraps non-staff public pages; `AppLayout` retains the administrative layout for staff users. Server supplies minimal capabilities and user data. Use Inertia forms for page actions and typed fetch wrapper for JSON endpoints with CSRF. Server is authority; never derive authorization from local storage.

Resident booking, concern reporting, AI chat, appointments, and announcement feeds require backend routes and data before controls are enabled. Do not route public booking cards to `/services` or `/certificates`: those are legacy certificate/document workflows. Do not expose blotter data through resident pages.

The unauthenticated home route is rendered through Blade `PublicLayout` and `welcome`, rather than the authenticated Inertia layout. It may present service discovery and sign-in/register calls to action, but it must not present unauthenticated booking, resident data, or fabricated published announcements.
## Components
AppShell, BottomNav, StatusBadge, RequestTimeline, AccessibleDialog, FormField, EmptyState, OfflineBanner, LanguageSwitcher, MetricCard, ChartWithTable, ChatMessage, SourceCitation, NotificationList. Use semantic HTML and accessible labels. Date display Asia/Manila. Pagination for lists; debounce search; lazy-load charts.
## PWA
Manifest name Project PRISM, short_name PRISM, standalone, start_url /home, 192/512 icons and maskable icon. Service worker caches only versioned public static assets and generic offline page. Network-only authenticated HTML/API, AI, downloads and verification. Clear app caches on logout/update; no sensitive localStorage/IndexedDB. Show offline banner and disable submissions; no background sync in MVP. Test Android Chrome and iOS Safari installation manually.
## Testing
Component tests for state, validation and accessibility; Playwright for role navigation, request flow, offline and logout. Test 360/390/768 widths, keyboard, screen reader smoke and slow network. Build must pass typecheck and lint.
