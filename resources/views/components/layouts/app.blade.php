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
<body class="min-h-svh bg-slate-50 font-sans antialiased dark:bg-background">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-background focus:px-3 focus:py-2">Skip to content</a>
    <x-offline-banner />

    <header class="sticky top-0 z-30 bg-brand-ink text-white shadow-sm standalone:pt-[env(safe-area-inset-top)]">
        <div class="mx-auto flex h-14 max-w-5xl items-center gap-6 px-4 md:h-16">
            <a href="/home" class="tap flex items-center gap-2 rounded-lg focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none">
                <x-brand-mark :size="32" />
                <span class="text-lg font-extrabold tracking-tight">PRISM</span>
            </a>

            <nav aria-label="Main" class="hidden flex-1 md:block">
                <ul class="flex gap-1">
                    @foreach ($items as $item)
                        @php $current = \App\Support\Navigation::isCurrent($item, $path); @endphp
                        <li>
                            <a href="{{ $item['href'] }}" @if ($current) aria-current="page" @endif
                               @class([
                                   'inline-flex h-10 items-center rounded-full px-4 text-sm font-medium hover:bg-white/10 focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none',
                                   'bg-white/15 text-brand-lime' => $current,
                                   'text-white/80' => ! $current,
                               ])>{{ $item['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="ml-auto flex items-center gap-3">
                <span class="hidden max-w-48 truncate text-sm text-white/70 lg:inline">{{ $user->name }}</span>
                <a href="/notifications"
                   class="tap relative inline-flex size-11 items-center justify-center rounded-full hover:bg-white/10 focus-visible:ring-2 focus-visible:ring-brand-lime focus-visible:outline-none"
                   aria-label="{{ $unread > 0 ? "Notifications, {$unread} unread" : 'Notifications' }}">
                    <x-lucide-bell class="size-5" aria-hidden="true" />
                    @if ($unread > 0)
                        <span aria-hidden="true" class="absolute top-1 right-1 min-w-5 rounded-full bg-brand-red px-1 text-center text-xs font-semibold text-white ring-2 ring-brand-ink">{{ $unread }}</span>
                    @endif
                </a>
            </div>
        </div>
    </header>

    <main id="main" tabindex="-1" class="pb-24 outline-none md:pb-10 standalone:pb-[calc(6rem+env(safe-area-inset-bottom))]">
        <div class="standalone:motion-safe:animate-page-in">
            <x-toast />
            {{ $slot }}
        </div>
    </main>

    <nav aria-label="Main" class="fixed inset-x-0 bottom-0 z-40 border-t bg-background/95 pb-[env(safe-area-inset-bottom)] backdrop-blur md:hidden">
        <ul class="mx-auto flex max-w-3xl">
            @foreach ($items as $item)
                @php $current = \App\Support\Navigation::isCurrent($item, $path); @endphp
                <li class="flex-1">
                    <a href="{{ $item['href'] }}" @if ($current) aria-current="page" @endif
                       @class([
                           'tap flex min-h-14 flex-col items-center justify-center gap-0.5 text-xs font-medium',
                           'text-brand-green dark:text-brand-lime' => $current,
                           'text-muted-foreground' => ! $current,
                       ])>
                        <span @class(['grid h-7 w-12 place-items-center rounded-full transition-colors', 'bg-accent' => $current])>
                            <x-dynamic-component :component="'lucide-'.$item['icon']" class="size-5" aria-hidden="true" />
                        </span>
                        <span @class(['font-semibold' => $current])>{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</body>
</html>
