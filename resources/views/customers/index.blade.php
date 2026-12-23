@extends('layouts.app')
@section('title', 'কাস্টমার')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-2xl font-bold text-slate-800">কাস্টমার তালিকা</h2>
    <a href="{{ route('customers.create') }}" class="btn-primary">+ নতুন কাস্টমার</a>
</div>

<form method="GET" class="card grid grid-cols-1 gap-3 p-4 sm:grid-cols-4">
    <input name="search" value="{{ request('search') }}" class="input" placeholder="নাম / মোবাইল / ঠিকানা খুঁজুন">
    <select name="status" class="input">
        <option value="">সব স্ট্যাটাস</option>
        @foreach ($statuses as $status)
            <option value="{{ $status->s_id }}" @selected((string) request('status') === (string) $status->s_id)>{{ $status->s_name }}</option>
        @endforeach
    </select>
    <select name="technician" class="input">
        <option value="">সব টেকনিশিয়ান</option>
        @foreach ($technicians as $technician)
            <option value="{{ $technician->id }}" @selected((string) request('technician') === (string) $technician->id)>{{ $technician->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn-secondary">ফিল্টার করুন</button>
</form>

<section class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[860px]">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">কাস্টমার</th>
                    <th class="th">সমস্যা</th>
                    <th class="th">টেকনিশিয়ান</th>
                    <th class="th">স্ট্যাটাস</th>
                    @if ($showMoney)
                        <th class="th text-right">বিল / জমা / বকেয়া</th>
                    @endif
                    <th class="th text-right">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($customers as $customer)
                    <tr class="hover:bg-slate-50">
                        <td class="td">
                            <span class="font-semibold text-slate-800">{{ $customer->c_name }}</span>
                            <span class="block text-xs text-slate-400">{{ $customer->c_phone }} · {{ $customer->c_address }}</span>
                        </td>
                        <td class="td max-w-[200px] truncate">{{ $customer->c_problem }}</td>
                        <td class="td">{{ $customer->technician?->name ?? '—' }}</td>
                        <td class="td">
                            <form method="POST" action="{{ route('customers.status', $customer) }}" class="flex items-center gap-1.5">
                                @csrf
                                <select name="status" class="input !w-auto !px-2 !py-1.5 text-xs" onchange="this.form.submit()">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->s_id }}" @selected($customer->status === $status->s_id)>{{ $status->s_name }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        @if ($showMoney)
                            <td class="td text-right whitespace-nowrap">
                                ৳{{ number_format($customer->price ?? 0) }} / ৳{{ number_format($customer->paid_amount) }} /
                                <span class="font-semibold {{ $customer->due_amount > 0 ? 'text-red-600' : 'text-emerald-600' }}">৳{{ number_format($customer->due_amount) }}</span>
                            </td>
                        @endif
                        <td class="td">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('customers.edit', $customer) }}" class="rounded-lg bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 hover:bg-brand-100">এডিট</a>
                                @if (auth()->user()->isAdminOrSuperAdmin())
                                    <form method="POST" action="{{ route('customers.destroy', $customer) }}"
                                          onsubmit="return confirm('এই কাস্টমার ডিলিট করবেন?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100">ডিলিট</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="td text-center text-slate-400" colspan="6">কোনো কাস্টমার পাওয়া যায়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($customers->hasPages())
        <div class="border-t border-slate-100 px-5 py-3">{{ $customers->links() }}</div>
    @endif
</section>
@endsection
