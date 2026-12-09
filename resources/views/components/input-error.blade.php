@props(['for', 'bag' => 'default'])
@error($for, $bag)
    <p id="{{ $for }}-error" {{ $attributes->class('text-sm text-red-600 dark:text-red-400') }}>{{ $message }}</p>
@enderror
