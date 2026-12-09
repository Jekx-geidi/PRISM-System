@props(['title' => null])
{{-- Full-screen dark brand page without app navigation: welcome, verify, errors. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="font-sans antialiased">
<main id="main" class="relative flex min-h-svh flex-col overflow-hidden bg-brand-ink text-white">
    <div aria-hidden="true" class="pointer-events-none absolute -top-32 left-1/2 size-[28rem] -translate-x-1/2 rounded-full bg-brand-green/35 blur-3xl"></div>
    {{ $slot }}
</main>
</body>
</html>
