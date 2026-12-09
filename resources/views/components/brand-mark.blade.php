@props(['size' => 64])
{{-- PRISM emblem from logos/ (pilot branding; not an official barangay seal). Decorative next to the "PRISM" wordmark. --}}
<img src="{{ $size > 64 ? '/images/prism-emblem-320.png' : '/images/prism-emblem-128.png' }}"
     width="{{ $size }}" height="{{ $size }}" alt="" {{ $attributes->class('rounded-full') }}>
