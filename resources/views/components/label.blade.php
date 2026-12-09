@props(['for'])
<label for="{{ $for }}" {{ $attributes->class('text-sm leading-none font-medium select-none') }}>{{ $slot }}</label>
