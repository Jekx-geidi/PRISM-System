@props(['status'])
@php
    $tones = [
        'neutral' => 'bg-slate-100 text-slate-800 ring-slate-300',
        'info' => 'bg-sky-50 text-sky-900 ring-sky-300',
        'success' => 'bg-emerald-50 text-emerald-900 ring-emerald-300',
        'warning' => 'bg-amber-50 text-amber-900 ring-amber-300',
        'danger' => 'bg-red-50 text-red-900 ring-red-300',
    ];
@endphp
{{-- Status as text plus colour, never colour alone (UIS). --}}
<span {{ $attributes->class(['inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset', $tones[\App\Support\Display::statusTone($status)]]) }}>{{ \App\Support\Display::statusLabel($status) }}</span>
