@props(['title' => 'Paknaan PRISMS | Your Digital Barangay', 'description' => 'Discover Paknaan PRISMS, a digital barangay platform for service booking, community reporting, barangay announcements, and intelligent resident assistance.'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    @include('partials.head', ['title' => $title, 'themeColor' => '#052e16'])
    <meta name="description" content="{{ $description }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="website">
    <link rel="canonical" href="{{ url()->current() }}">
    <style>
        #home .text-slate-600 { color: rgba(255, 255, 255, .85); }
        .dark #about,
        .dark #about + section,
        .dark #announcements + section,
        .dark #announcements + section + section { background-color: #0c1710; }
        .dark #announcements + section h2,
        .dark #announcements + section + section h2 { color: #f8fafc; }
        .dark #announcements + section .text-slate-600,
        .dark #announcements + section + section .text-slate-600 { color: #cbd5d1; }
        .dark #services .bg-white,
        .dark #about .bg-white,
        .dark #announcements .bg-white { background-color: #101b14; }
        .dark #services .border,
        .dark #announcements .border { border-color: rgba(255, 255, 255, .12); }
        .dark #services .text-slate-500,
        .dark #about .text-slate-600,
        .dark #how-it-works .text-slate-500,
        .dark #how-it-works .text-slate-600,
        .dark #announcements .text-slate-500,
        .dark #announcements .text-slate-600 { color: #b6c4ba; }
    </style>
</head>
<body class="bg-white font-sans text-slate-900 antialiased transition-colors duration-200 dark:bg-[#07100c] dark:text-slate-100">
    {{--
        Installed-app splash: white logo screen, then a CSS fade to the page (no JavaScript needed).
        Browser visits never see it; it shows once per app session.
    --}}
    <div data-splash aria-hidden="true"
         class="fixed inset-0 z-[60] hidden place-items-center bg-white motion-safe:animate-splash-out motion-reduce:hidden standalone:grid dark:bg-[#07100c]">
        <div class="flex items-center gap-3 motion-safe:animate-splash-logo">
            <x-brand-mark :size="64" />
            <span class="text-4xl font-extrabold tracking-tight text-brand-ink dark:text-white">PRISMS</span>
        </div>
    </div>
    <script>
        try {
            if (sessionStorage.getItem('prism-splash-seen')) {
                document.querySelector('[data-splash]').remove();
            }
            sessionStorage.setItem('prism-splash-seen', '1');
        } catch (e) {}
    </script>
    {{ $slot }}
</body>
</html>
