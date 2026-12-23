@extends('layouts.app')
@section('title', 'টেকনিশিয়ান')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-2xl font-bold text-slate-800">টেকনিশিয়ান তালিকা</h2>
    @if (auth()->user()->isAdminOrSuperAdmin())
        <a href="{{ route('users.create') }}" class="btn-primary">+ নতুন টেকনিশিয়ান</a>
    @endif
</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @forelse ($technicians as $technician)
        <div class="card p-5">
            <div class="flex items-center gap-3">
                @if ($technician->profile_photo_url)
                    <img src="{{ asset('storage/'.$technician->profile_photo_url) }}" alt="" class="h-12 w-12 rounded-full object-cover">
                @else
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-100 text-lg font-bold text-brand-700">{{ mb_substr($technician->name, 0, 1) }}</span>
                @endif
                <div>
                    <p class="font-bold text-slate-800">{{ $technician->name }}</p>
                    <p class="text-xs text-slate-500">{{ $technician->email }}</p>
                </div>
            </div>
            <dl class="mt-4 grid grid-cols-3 gap-2 text-center">
                <div class="rounded-xl bg-slate-50 py-2.5">
                    <dt class="text-[11px] text-slate-500">মোট কাজ</dt>
                    <dd class="font-bold text-slate-800">{{ $technician->jobs_count }}</dd>
                </div>
                <div class="rounded-xl bg-sky-50 py-2.5">
                    <dt class="text-[11px] text-slate-500">চলছে</dt>
                    <dd class="font-bold text-sky-700">{{ $technician->running_count }}</dd>
                </div>
                <div class="rounded-xl bg-emerald-50 py-2.5">
                    <dt class="text-[11px] text-slate-500">শেষ করেছে</dt>
                    <dd class="font-bold text-emerald-700">{{ $technician->completed_count }}</dd>
                </div>
            </dl>
            @if ($showMoney)
                <p class="mt-3 text-sm text-slate-600">জমা দিয়েছেন: <span class="font-bold text-slate-800">৳{{ number_format($technician->collected_total ?? 0) }}</span></p>
            @endif
            @if (auth()->user()->isAdminOrSuperAdmin())
                <a href="{{ route('jobs', ['technician' => $technician->id]) }}" class="mt-3 inline-block text-sm font-semibold text-brand-600 hover:text-brand-700">কাজগুলো দেখুন →</a>
            @endif
        </div>
    @empty
        <p class="text-slate-500">কোনো টেকনিশিয়ান নেই।</p>
    @endforelse
</div>
@endsection
