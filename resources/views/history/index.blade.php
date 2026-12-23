@extends('layouts.app')
@section('title', 'আগের কাজ')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">আগের কাজ</h2>
        <p class="text-sm text-slate-500">শেষ হয়েছে {{ $completedCount }}টি · বাতিল হয়েছে {{ $cancelledCount }}টি</p>
    </div>
    <form method="GET" class="flex gap-2">
        <select name="status" class="input !w-auto" onchange="this.form.submit()">
            <option value="">সব</option>
            <option value="{{ \App\Models\Status::COMPLETED }}" @selected((string) request('status') === (string) \App\Models\Status::COMPLETED)>Completed</option>
            <option value="{{ \App\Models\Status::CANCELLED }}" @selected((string) request('status') === (string) \App\Models\Status::CANCELLED)>Cancelled</option>
        </select>
    </form>
</div>

<section class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[820px]">
            <thead class="bg-slate-50">
                <tr><th class="th">কাস্টমার</th><th class="th">সমস্যা</th><th class="th">টেকনিশিয়ান</th><th class="th">স্ট্যাটাস</th><th class="th text-right">বিল / জমা / বকেয়া</th><th class="th">শেষ আপডেট</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($jobs as $job)
                    <tr class="hover:bg-slate-50">
                        <td class="td">
                            <span class="font-semibold text-slate-800">{{ $job->c_name }}</span>
                            <span class="block text-xs text-slate-400">{{ $job->c_phone }}</span>
                        </td>
                        <td class="td max-w-[200px] truncate">{{ $job->c_problem }}</td>
                        <td class="td">{{ $job->technician?->name ?? '—' }}</td>
                        <td class="td"><x-status-badge :status="$job->status" :label="$job->status_label" /></td>
                        <td class="td text-right whitespace-nowrap">৳{{ number_format($job->price ?? 0) }} / ৳{{ number_format($job->paid_amount) }} / <span class="font-semibold {{ $job->due_amount > 0 ? 'text-red-600' : 'text-emerald-600' }}">৳{{ number_format($job->due_amount) }}</span></td>
                        <td class="td">{{ $job->updated_at?->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td class="td text-center text-slate-400" colspan="6">এখনো শেষ হওয়া কোনো কাজ নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($jobs->hasPages())
        <div class="border-t border-slate-100 px-5 py-3">{{ $jobs->links() }}</div>
    @endif
</section>
@endsection
