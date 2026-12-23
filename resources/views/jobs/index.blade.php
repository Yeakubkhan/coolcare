@extends('layouts.app')
@section('title', $isTechnician ? 'আমার কাজ' : 'কাজের তালিকা')
@section('content')
<div>
    <h2 class="text-2xl font-bold text-slate-800">{{ $isTechnician ? 'আমার কাজ' : 'কাজের তালিকা' }}</h2>
    <p class="text-sm text-slate-500">
        {{ $isTechnician ? 'স্ট্যাটাস আপডেট করুন এবং কাস্টমার কত টাকা দিয়েছেন তা যোগ করুন।' : 'সব অ্যাসাইন করা কাজ একসাথে দেখুন।' }}
    </p>
</div>

<form method="GET" class="card grid grid-cols-1 gap-3 p-4 sm:grid-cols-3">
    @unless ($isTechnician)
        <select name="technician" class="input">
            <option value="">সব টেকনিশিয়ান</option>
            @foreach ($technicians as $technician)
                <option value="{{ $technician->id }}" @selected((string) request('technician') === (string) $technician->id)>{{ $technician->name }}</option>
            @endforeach
        </select>
    @endunless
    <select name="status" class="input">
        <option value="">সব স্ট্যাটাস</option>
        @foreach ($statuses as $status)
            <option value="{{ $status->s_id }}" @selected((string) request('status') === (string) $status->s_id)>{{ $status->s_name }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn-secondary">ফিল্টার করুন</button>
</form>

<section class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[920px]">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">কাস্টমার</th>
                    <th class="th">সমস্যা</th>
                    @unless ($isTechnician)
                        <th class="th">টেকনিশিয়ান</th>
                    @endunless
                    <th class="th">স্ট্যাটাস আপডেট</th>
                    <th class="th text-right">বিল / জমা / বকেয়া</th>
                    <th class="th">টাকা যোগ করুন</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($jobs as $job)
                    <tr class="hover:bg-slate-50">
                        <td class="td">
                            <span class="font-semibold text-slate-800">{{ $job->c_name }}</span>
                            <span class="block text-xs text-slate-400">{{ $job->c_phone }} · {{ $job->c_address }}</span>
                        </td>
                        <td class="td max-w-[200px] truncate">{{ $job->c_problem }}</td>
                        @unless ($isTechnician)
                            <td class="td">{{ $job->technician?->name ?? '—' }}</td>
                        @endunless
                        <td class="td">
                            <form method="POST" action="{{ route('jobs.status', $job) }}" class="flex items-center gap-1.5">
                                @csrf
                                <select name="status" class="input !w-auto !px-2 !py-1.5 text-xs" onchange="this.form.submit()">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->s_id }}" @selected($job->status === $status->s_id)>{{ $status->s_name }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="td text-right whitespace-nowrap">
                            ৳{{ number_format($job->price ?? 0) }} / ৳{{ number_format($job->paid_amount) }} /
                            <span class="font-semibold {{ $job->due_amount > 0 ? 'text-red-600' : 'text-emerald-600' }}">৳{{ number_format($job->due_amount) }}</span>
                        </td>
                        <td class="td">
                            <form method="POST" action="{{ route('jobs.payment', $job) }}" class="flex items-center gap-2">
                                @csrf
                                <input name="amount" type="number" min="1" class="input !w-28 !py-2" placeholder="টাকা (৳)" required>
                                <button type="submit" class="btn-primary !px-3.5 !py-2">যোগ</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="td text-center text-slate-400" colspan="6">কোনো কাজ পাওয়া যায়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($jobs->hasPages())
        <div class="border-t border-slate-100 px-5 py-3">{{ $jobs->links() }}</div>
    @endif
</section>
@endsection
