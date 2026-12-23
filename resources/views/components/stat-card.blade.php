@props(['title', 'value', 'hint' => null, 'color' => 'blue'])
@php
    $colors = [
        'blue' => 'bg-brand-50 text-brand-600',
        'violet' => 'bg-violet-50 text-violet-600',
        'orange' => 'bg-orange-50 text-orange-600',
        'green' => 'bg-emerald-50 text-emerald-600',
        'red' => 'bg-red-50 text-red-600',
        'slate' => 'bg-slate-100 text-slate-600',
    ];
@endphp
<div class="card p-5">
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-sm text-slate-500">{{ $title }}</p>
            <p class="mt-1.5 text-3xl font-bold text-slate-800">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1 text-xs text-slate-400">{{ $hint }}</p>
            @endif
        </div>
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $colors[$color] ?? $colors['blue'] }}">
            {{ $slot }}
        </span>
    </div>
</div>
