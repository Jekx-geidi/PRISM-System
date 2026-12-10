@props(['title' => 'Paknaan PRISMS | Your Digital Barangay', 'description' => 'Discover Paknaan PRISMS, a digital barangay platform for service booking, community reporting, barangay announcements, and intelligent resident assistance.'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    @include('partials.head', ['title' => $title, 'themeColor' => '#183090'])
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
        .dark #announcements + section + section { background-color: #0d1536; }
        .dark #announcements + section h2,
        .dark #announcements + section + section h2 { color: #f8fafc; }
        .dark #announcements + section .text-slate-600,
        .dark #announcements + section + section .text-slate-600 { color: #cbd3e6; }
        .dark #services .bg-white,
        .dark #about .bg-white,
        .dark #announcements .bg-white { background-color: #111a3d; }
        .dark #services .border,
        .dark #announcements .border { border-color: rgba(255, 255, 255, .12); }
        .dark #services .text-slate-500,
        .dark #about .text-slate-600,
        .dark #how-it-works .text-slate-500,
        .dark #how-it-works .text-slate-600,
        .dark #announcements .text-slate-500,
        .dark #announcements .text-slate-600 { color: #b8c2dc; }
    </style>
</head>
<body class="bg-white font-sans text-slate-900 antialiased transition-colors duration-200 dark:bg-[#0b153f] dark:text-slate-100">
    <x-app-splash />
    {{ $slot }}
</body>
</html>
