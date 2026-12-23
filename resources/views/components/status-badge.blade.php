@props(['status' => null, 'label' => null])
@php
    $classes = match ((int) $status) {
        \App\Models\Status::PENDING => 'bg-amber-100 text-amber-800',
        \App\Models\Status::ASSIGNED => 'bg-violet-100 text-violet-800',
        \App\Models\Status::RUNNING => 'bg-sky-100 text-sky-800',
        \App\Models\Status::COMPLETED => 'bg-emerald-100 text-emerald-800',
        \App\Models\Status::CANCELLED => 'bg-red-100 text-red-700',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {$classes}"]) }}>
    {{ $label ?? \App\Models\Status::nameFor($status !== null ? (int) $status : null) }}
</span>
