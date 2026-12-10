@props(['title' => null, 'heading' => null, 'description' => null])
{{--
    Shared login / registration shell (PRISMS auth redesign).
    Desktop: forest-green brand panel (~45%) + form (~55%). Mobile: compact logo, single column.
--}}
@php
    $benefits = [
        ['calendar-check', 'Book barangay services', 'Schedule your visit to the barangay hall.'],
        ['megaphone', 'Report community concerns', 'Reach the committee that handles it.'],
        ['newspaper', 'Get barangay announcements', 'Advisories, activities and updates in one place.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title ?? $heading])
</head>
<body class="bg-white font-sans text-[#111827] antialiased dark:bg-background dark:text-foreground">
<x-app-splash />
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-white focus:px-3 focus:py-2 focus:text-[#111827]">Skip to form</a>
<x-offline-banner />

<div class="min-h-svh lg:grid lg:grid-cols-[45fr_55fr]">
    {{-- Brand panel: desktop only. --}}
    <aside class="relative hidden overflow-hidden bg-[#0B153F] text-white lg:sticky lg:top-0 lg:flex lg:h-svh lg:self-start lg:flex-col lg:justify-between lg:p-8 xl:p-10">
        <a href="/" class="flex w-fit items-center gap-3 rounded-lg focus-visible:ring-2 focus-visible:ring-[#F3B641] focus-visible:outline-none">
            <x-brand-mark :size="44" />
            <span class="grid leading-tight">
                <span class="text-lg font-extrabold tracking-tight">PRISMS</span>
                <span class="text-xs text-white/70">Barangay Paknaan, Mandaue City</span>
            </span>
        </a>

        <div class="grid gap-5 py-5 xl:gap-6 xl:py-6">
            <div class="grid gap-3">
                <p class="text-sm font-semibold tracking-wide text-[#F3B641] uppercase">Paknaan PRISMS</p>
                <p class="max-w-md text-4xl leading-tight font-bold tracking-tight xl:text-5xl">Your barangay, closer to you.</p>
            </div>
            <ul class="grid max-w-md gap-4">
                @foreach ($benefits as [$icon, $label, $text])
                    <li class="flex items-start gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-[10px] bg-white/10 text-[#F3B641]">
                            <x-dynamic-component :component="'lucide-'.$icon" class="size-5" aria-hidden="true" />
                        </span>
                        <span>
                            <span class="block font-semibold">{{ $label }}</span>
                            <span class="block text-sm text-white/70">{{ $text }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>

        <figure class="relative overflow-hidden rounded-xl">
            <img src="/images/community-assembly.jpg" alt="Residents attending a community assembly" class="aspect-[16/7] w-full object-cover">
            <figcaption class="absolute inset-x-0 bottom-0 bg-linear-to-t from-[#0B153F]/90 to-transparent px-4 pt-8 pb-3 text-xs text-white/85">
                Built for Barangay Paknaan residents. Some services open in stages during the pilot.
            </figcaption>
        </figure>
    </aside>

    {{-- Form column --}}
    <main id="main" class="flex min-h-svh flex-col bg-white px-5 pt-5 pb-8 sm:px-8 dark:bg-background lg:min-h-0 lg:px-12 standalone:pt-[calc(1.25rem+env(safe-area-inset-top))] standalone:pb-[calc(2rem+env(safe-area-inset-bottom))]">
        <div class="flex items-center justify-between gap-4">
            <a href="/" class="inline-flex min-h-11 items-center gap-1.5 rounded-lg text-sm font-medium text-[#64748B] hover:text-[#183090] focus-visible:ring-2 focus-visible:ring-[#183090] focus-visible:outline-none dark:text-muted-foreground dark:hover:text-brand-lime">
                <x-lucide-arrow-left class="size-4" aria-hidden="true" /> Back to Home
            </a>
            <x-theme-toggle class="size-11 rounded-full text-xl text-[#64748B] hover:bg-[#F2F7FE] focus-visible:ring-[#183090] dark:text-muted-foreground dark:hover:bg-accent" />
        </div>

        <div class="mx-auto flex w-full max-w-[460px] flex-1 flex-col justify-center gap-4 py-4 sm:gap-6 sm:py-6 standalone:motion-safe:animate-page-in">
            {{-- Compact logo: mobile and tablet only. --}}
            <a href="/" class="hidden w-fit items-center gap-2.5 rounded-lg focus-visible:ring-2 focus-visible:ring-[#183090] focus-visible:outline-none sm:flex lg:hidden">
                <x-brand-mark :size="36" />
                <span class="grid leading-tight">
                    <span class="text-base font-extrabold tracking-tight">PRISMS</span>
                    <span class="text-[11px] text-[#64748B] dark:text-muted-foreground">Barangay Paknaan</span>
                </span>
            </a>

            <div class="grid gap-1.5">
                <h1 class="text-[1.75rem] leading-tight font-bold tracking-tight">{{ $heading }}</h1>
                @if ($description)
                    <p class="text-[#64748B] dark:text-muted-foreground">{{ $description }}</p>
                @endif
            </div>

            @if (session('status'))
                <p role="status" class="rounded-[10px] bg-[#F2F7FE] p-3 text-sm font-medium text-[#183090] dark:bg-accent dark:text-accent-foreground">{{ session('status') }}</p>
            @endif

            {{ $slot }}
        </div>
    </main>
</div>
</body>
</html>
