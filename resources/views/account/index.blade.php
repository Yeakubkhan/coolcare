@extends('layouts.app')
@section('title', 'টাকার হিসাব')
@section('content')
<h2 class="text-2xl font-bold text-slate-800">টাকার হিসাব</h2>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-stat-card title="মোট বিল" value="৳{{ number_format($billed) }}" color="slate">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" d="M3 7a2 2 0 0 1 2-2h13a1 1 0 0 1 1 1v2m0 0v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"/></svg>
    </x-stat-card>
    <x-stat-card title="মোট জমা" value="৳{{ number_format($collected) }}" color="green">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" d="m5 13 4 4L19 7"/></svg>
    </x-stat-card>
    <x-stat-card title="মোট বকেয়া" value="৳{{ number_format($due) }}" color="red">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
    </x-stat-card>
    <x-stat-card title="আজকের জমা (আপডেট অনুযায়ী)" value="৳{{ number_format($todayCollected) }}" color="blue">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg>
    </x-stat-card>
</div>

<section class="card overflow-hidden">
    <h3 class="border-b border-slate-100 px-5 py-4 font-bold text-slate-800">টেকনিশিয়ান অনুযায়ী হিসাব</h3>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[720px]">
            <thead class="bg-slate-50">
                <tr><th class="th">টেকনিশিয়ান</th><th class="th">মোট কাজ</th><th class="th">শেষ করেছে</th><th class="th text-right">বিল</th><th class="th text-right">জমা</th><th class="th text-right">বকেয়া</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($technicianRows as $row)
                    <tr>
                        <td class="td font-semibold text-slate-800">{{ $row->name }}</td>
                        <td class="td">{{ $row->jobs_count }}</td>
                        <td class="td">{{ $row->completed_count }}</td>
                        <td class="td text-right">৳{{ number_format($row->billed_total ?? 0) }}</td>
                        <td class="td text-right">৳{{ number_format($row->collected_total ?? 0) }}</td>
                        <td class="td text-right font-semibold text-red-600">৳{{ number_format(max(0, ($row->billed_total ?? 0) - ($row->collected_total ?? 0))) }}</td>
                    </tr>
                @empty
                    <tr><td class="td text-center text-slate-400" colspan="6">কোনো টেকনিশিয়ান নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="card overflow-hidden">
    <h3 class="border-b border-slate-100 px-5 py-4 font-bold text-slate-800">বকেয়া আছে যাদের</h3>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[720px]">
            <thead class="bg-slate-50">
                <tr><th class="th">কাস্টমার</th><th class="th">টেকনিশিয়ান</th><th class="th">স্ট্যাটাস</th><th class="th text-right">বিল / জমা / বকেয়া</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($dueCustomers as $customer)
                    <tr>
                        <td class="td">
                            <span class="font-semibold text-slate-800">{{ $customer->c_name }}</span>
                            <span class="block text-xs text-slate-400">{{ $customer->c_phone }}</span>
                        </td>
                        <td class="td">{{ $customer->technician?->name ?? '—' }}</td>
                        <td class="td"><x-status-badge :status="$customer->status" :label="$customer->status_label" /></td>
                        <td class="td text-right whitespace-nowrap">৳{{ number_format($customer->price ?? 0) }} / ৳{{ number_format($customer->paid_amount) }} / <span class="font-semibold text-red-600">৳{{ number_format($customer->due_amount) }}</span></td>
                    </tr>
                @empty
                    <tr><td class="td text-center text-slate-400" colspan="4">কারো বকেয়া নেই। 🎉</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($dueCustomers->hasPages())
        <div class="border-t border-slate-100 px-5 py-3">{{ $dueCustomers->links() }}</div>
    @endif
</section>
@endsection
