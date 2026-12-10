<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ? $title.' · PRISMS' : 'PRISMS' }}</title>

{{-- Apply the saved appearance before paint to avoid a flash. --}}
<script>
    (function () {
        const appearance = @json($appearance ?? request()->cookie('appearance', 'system'));
        if (appearance === 'dark' || (appearance === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    })();
</script>

<link rel="icon" href="/favicon.png" type="image/png" sizes="32x32">
<link rel="apple-touch-icon" href="/icons/apple-touch-icon-180.png">
<link rel="manifest" href="/manifest.webmanifest">
<meta name="theme-color" content="{{ $themeColor ?? '#0b153f' }}">

@fonts
@vite(['resources/css/app.css', 'resources/js/app.js'])
