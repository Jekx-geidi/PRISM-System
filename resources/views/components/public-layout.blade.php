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
</head>
<body class="bg-white font-sans text-slate-900 antialiased">
    {{--
        Installed-app splash: white logo screen, then a CSS fade to the page (no JavaScript needed).
        Browser visits never see it; it shows once per app session.
    --}}
    <div data-splash aria-hidden="true"
         class="fixed inset-0 z-[60] hidden place-items-center bg-white motion-safe:animate-splash-out motion-reduce:hidden standalone:grid">
        <div class="flex items-center gap-3 motion-safe:animate-splash-logo">
            <x-brand-mark :size="64" />
            <span class="text-4xl font-extrabold tracking-tight text-brand-ink">PRISMS</span>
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
