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
    {{ $slot }}
</body>
</html>
