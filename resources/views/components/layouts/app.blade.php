@props(['title' => null, 'heading' => null])
{{--
    Staff shell (UIS). Phone: top bar plus bottom navigation. Desktop: sidebar, page and an
    updates column. Residents use x-layouts.resident instead.
--}}
@php
    $user = auth()->user();
    $path = '/'.ltrim(request()->path(), '/');
    $items = \App\Support\Navigation::for($user);
    $unread = \App\Http\Controllers\Api\NotificationController::unreadCount($user);
    $pageTitle = $heading ?? ($path === '/home'
        ? 'Overview'
        : (collect($items)->first(fn ($item) => \App\Support\Navigation::isCurrent($item, $path))['label'] ?? 'PRISM'));
    $roles = implode(', ', array_map(fn ($role) => $role->value, $user->roleNames()));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="font-sans antialiased">
<div class="min-h-svh bg-background text-foreground">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-background focus:px-3 focus:py-2">Skip to content</a>
    <x-offline-banner />

    {{-- Phone and tablet --}}
    <header class="sticky top-0 z-30 border-b bg-background/95 shadow-sm backdrop-blur lg:hidden standalone:pt-[env(safe-area-inset-top)]">
        <div class="mx-auto flex h-14 max-w-5xl items-center gap-6 px-4 md:h-16">
            <a href="/home" class="tap flex items-center gap-2 rounded-lg focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:outline-none">
                <x-brand-mark :size="32" />
                <span class="text-sm font-extrabold tracking-tight">PRISM</span>
            </a>
            <div class="ml-auto flex items-center gap-1">
                <x-theme-toggle class="size-11 rounded-full text-xl hover:bg-accent focus-visible:ring-brand-green" />
                <x-notification-bell :unread="$unread" badge="bg-brand-lime text-brand-ink ring-2 ring-background" class="tap size-11 rounded-full text-xl hover:bg-accent focus-visible:ring-brand-green" />
            </div>
        </div>
    </header>

    {{-- Desktop: sidebar | page | updates. Below lg only the page column shows. --}}
    <div class="mx-auto max-w-[1600px] lg:grid lg:min-h-svh lg:grid-cols-[15rem_minmax(0,1fr)_18rem] lg:border-x lg:border-white/8">
        <aside class="hidden border-r border-white/8 bg-[#0b1024] p-4 lg:block">
            <a href="/home" class="mb-8 flex items-center gap-3 rounded-lg p-2 focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none">
                <x-brand-mark :size="34" />
                <span class="grid">
                    <span class="text-sm font-extrabold tracking-[0.16em] text-white">PRISM</span>
                    <span class="text-[10px] tracking-wide text-white/65 uppercase">Barangay Paknaan</span>
                </span>
            </a>
            <p class="mb-2 px-3 text-[10px] font-bold tracking-[0.14em] text-white/65 uppercase">Workspace</p>
            <nav aria-label="Main">
                <ul class="grid gap-1">
                    @foreach ($items as $item)
                        @php $current = \App\Support\Navigation::isCurrent($item, $path); @endphp
                        <li>
                            <a href="{{ $item['href'] }}" @if ($current) aria-current="page" @endif
                               class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-medium transition-colors focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none {{ $current ? 'bg-brand-lime text-brand-ink' : 'text-white/65 hover:bg-white/8 hover:text-white' }}">
                                <x-dynamic-component :component="'lucide-'.$item['icon']" class="size-4" aria-hidden="true" />
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
            <div class="mt-8 border-t border-white/8 pt-5">
                <p class="px-3 text-[10px] font-bold tracking-[0.14em] text-white/65 uppercase">Signed in as</p>
                <p class="mt-2 px-3 text-sm font-medium text-white">{{ $user->name }}</p>
                <p class="mt-1 px-3 text-xs text-white/65">{{ $roles }}</p>
            </div>
        </aside>

        <div class="min-w-0">
            <header class="hidden h-18 items-center justify-between border-b border-white/8 bg-brand-ink px-7 lg:flex">
                <div>
                    <p class="text-xs text-muted-foreground">Dashboard</p>
                    <p class="text-base font-semibold text-white">{{ $pageTitle }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <x-theme-toggle class="size-10 rounded-lg border border-white/10 text-white/65 hover:bg-white/8 hover:text-white focus-visible:ring-brand-lime" />
                    <x-notification-bell :unread="$unread" badge="bg-brand-lime text-brand-ink" class="size-10 rounded-lg border border-white/10 text-white/65 hover:bg-white/8 hover:text-white focus-visible:ring-brand-lime" />
                </div>
            </header>
            <main id="main" tabindex="-1" class="pb-24 outline-none lg:pb-10 standalone:pb-[calc(6rem+env(safe-area-inset-bottom))]">
                <div class="standalone:motion-safe:animate-page-in lg:motion-safe:animate-page-in">
                    <x-toast />
                    {{ $slot }}
                </div>
            </main>
        </div>

        <aside aria-label="System summary" class="hidden border-l border-white/8 bg-[#0b1024] p-5 lg:block">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold text-white">Updates</h2>
                <a href="/notifications" class="text-xs font-medium text-brand-lime hover:underline">View all</a>
            </div>
            <a href="/notifications" class="mt-4 grid gap-1 rounded-lg border border-white/8 bg-white/3 p-4 hover:border-brand-lime/35 focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none">
                <span class="flex items-center gap-2 text-xs font-medium text-white/65">
                    <x-lucide-bell class="size-3.5 text-brand-lime" aria-hidden="true" /> Notifications
                </span>
                <span class="text-2xl font-bold text-white">{{ $unread }}</span>
                <span class="text-xs text-white/70">Unread updates</span>
            </a>
            <div class="mt-7 border-t border-white/8 pt-5">
                <h2 class="text-sm font-semibold text-white">Workspace status</h2>
                <ul class="mt-4 grid gap-4 text-sm">
                    <li class="flex gap-3">
                        <x-lucide-circle-dot class="mt-0.5 size-4 shrink-0 text-brand-lime" aria-hidden="true" />
                        <span><span class="block text-white/80">Private workspace</span><span class="text-xs text-white/70">Your records stay scoped to your access.</span></span>
                    </li>
                    <li class="flex gap-3">
                        <x-lucide-shield-check class="mt-0.5 size-4 shrink-0 text-brand-lime" aria-hidden="true" />
                        <span><span class="block text-white/80">Secure pilot</span><span class="text-xs text-white/70">Synthetic data only.</span></span>
                    </li>
                </ul>
            </div>
        </aside>
    </div>


    <nav aria-label="Main" class="fixed inset-x-0 bottom-0 z-40 border-t bg-background/95 pb-[env(safe-area-inset-bottom)] backdrop-blur md:hidden">
        <ul class="mx-auto flex max-w-3xl">
            @foreach ($items as $item)
                @php $current = \App\Support\Navigation::isCurrent($item, $path); @endphp
                <li class="flex-1">
                    <a href="{{ $item['href'] }}" @if ($current) aria-current="page" @endif
                       class="tap flex min-h-14 flex-col items-center justify-center gap-0.5 text-xs font-medium {{ $current ? 'text-brand-green dark:text-brand-lime' : 'text-muted-foreground' }}">
                        <span @class(['grid h-7 w-12 place-items-center rounded-full transition-colors', 'bg-accent' => $current])>
                            <x-dynamic-component :component="'lucide-'.$item['icon']" class="size-5" aria-hidden="true" />
                        </span>
                        <span @class(['font-semibold' => $current])>{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</div>
</body>
</html>
