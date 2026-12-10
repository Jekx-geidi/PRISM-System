@props(['title' => null])
@php
    $user = auth()->user();
    $path = '/'.ltrim(request()->path(), '/');
    $items = \App\Support\Navigation::for($user);
    $unread = \App\Http\Controllers\Api\NotificationController::unreadCount($user);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="font-sans antialiased">
<x-app-splash />
<div class="min-h-svh bg-background text-foreground">
    <a href="#resident-main" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-background focus:px-3 focus:py-2">Skip to content</a>
    <x-offline-banner />

    <header class="sticky top-0 z-30 border-b bg-background/95 backdrop-blur standalone:pt-[env(safe-area-inset-top)]">
        <div class="mx-auto flex h-16 max-w-6xl items-center gap-3 px-4 lg:px-6">
            <a href="/home" class="flex items-center gap-2 rounded-lg focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:outline-none">
                <x-brand-mark :size="34" />
                <span class="grid leading-tight">
                    <span class="text-sm font-extrabold tracking-tight">Paknaan PRISMS</span>
                    <span class="text-[11px] text-muted-foreground">Barangay Paknaan, Mandaue City</span>
                </span>
            </a>
            <div class="ml-auto hidden md:block">
                @include('partials.resident-nav', ['items' => $items, 'path' => $path, 'mobile' => false])
            </div>
            <x-theme-toggle class="ml-auto size-11 rounded-full text-xl text-foreground hover:bg-accent focus-visible:ring-brand-green md:ml-0" />
            <x-notification-bell :unread="$unread" class="size-11 rounded-full text-xl hover:bg-accent focus-visible:ring-brand-green" />
            <a href="/profile" aria-label="Open account" class="hidden size-9 items-center justify-center rounded-full bg-accent text-brand-green hover:bg-brand-sky/10 md:inline-flex">
                <x-lucide-user-round class="size-4" aria-hidden="true" />
            </a>
        </div>
    </header>

    <main id="resident-main" tabindex="-1" class="mx-auto w-full max-w-6xl px-4 py-6 pb-24 outline-none md:pb-8 lg:px-6 lg:py-8 standalone:pb-[calc(6rem+env(safe-area-inset-bottom))]">
        <div class="standalone:motion-safe:animate-page-in">
            <x-toast />
            {{ $slot }}
        </div>
    </main>

    <div class="fixed inset-x-0 bottom-0 z-30 border-t bg-background/95 pb-[env(safe-area-inset-bottom)] backdrop-blur md:hidden">
        @include('partials.resident-nav', ['items' => $items, 'path' => $path, 'mobile' => true])
    </div>
</div>
</body>
</html>
