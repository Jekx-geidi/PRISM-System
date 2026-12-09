@props(['for', 'bag' => 'default'])
{{-- Always rendered so client-side validation (resources/js/modules/validation.js) can fill it in. --}}
<p id="{{ $for }}-error" data-error-for="{{ $for }}" {{ $attributes->class('flex items-start gap-1.5 text-sm text-red-700 empty:hidden dark:text-red-400') }}>@error($for, $bag){{ $message }}@enderror</p>
