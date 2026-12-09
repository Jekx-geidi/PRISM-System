@props(['title' => null, 'heading' => null, 'description' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title ?? $heading])
</head>
<body class="font-sans antialiased">
<div class="flex min-h-svh flex-col bg-brand-ink md:grid md:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
    <header class="relative overflow-hidden px-6 pt-10 pb-16 text-white standalone:pt-[calc(2.5rem+env(safe-area-inset-top))] md:flex md:flex-col md:justify-center md:p-12">
        <div aria-hidden="true" class="pointer-events-none absolute -top-24 left-1/2 size-80 -translate-x-1/2 rounded-full bg-brand-green/30 blur-3xl md:top-1/4 md:size-[32rem]"></div>
        <a href="/" class="tap relative mx-auto flex w-fit items-center gap-3 rounded-lg focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none md:mx-0 md:flex-col md:items-start md:gap-6">
            <span class="md:hidden"><x-brand-mark :size="56" /></span>
            <span class="hidden md:block"><x-brand-mark :size="120" /></span>
            <span class="grid leading-tight">
                <span class="text-2xl font-extrabold tracking-tight md:text-5xl">PRISM</span>
                <span class="text-sm font-medium text-brand-lime md:mt-2 md:text-lg">Barangay Paknaan</span>
            </span>
        </a>
        <p class="relative mt-6 hidden max-w-sm text-lg text-white/75 md:block">
            Request certificates, follow every step and get notified, from any phone or computer.
        </p>
    </header>

    <main id="main" class="relative -mt-8 flex-1 rounded-t-3xl bg-background px-6 pt-8 pb-10 standalone:pb-[calc(2.5rem+env(safe-area-inset-bottom))] md:mt-0 md:flex md:items-center md:rounded-none md:rounded-l-3xl md:px-12">
        <div class="mx-auto grid w-full max-w-sm gap-6 standalone:motion-safe:animate-page-in">
            <div class="grid gap-1">
                <h1 class="text-2xl font-bold tracking-tight">{{ $heading }}</h1>
                @if ($description)
                    <p class="text-muted-foreground">{{ $description }}</p>
                @endif
            </div>
            @if (session('status'))
                <p role="status" class="rounded-xl bg-accent p-3 text-sm font-medium text-accent-foreground">{{ session('status') }}</p>
            @endif
            {{ $slot }}
        </div>
    </main>
</div>
</body>
</html>
