@extends('layouts.app')
@section('title', 'বুকিং')
@section('content')
<div>
    <h2 class="text-2xl font-bold text-slate-800">নতুন বুকিং</h2>
    <p class="text-sm text-slate-500">যেসব কাস্টমারের টেকনিশিয়ান অ্যাসাইন করা হয়নি, তাদের এখান থেকে অ্যাসাইন করুন।</p>
</div>

<section class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[820px]">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">কাস্টমার</th>
                    <th class="th">সমস্যা</th>
                    <th class="th">স্ট্যাটাস</th>
                    <th class="th">টেকনিশিয়ান অ্যাসাইন</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($customers as $customer)
                    <tr class="hover:bg-slate-50">
                        <td class="td">
                            <span class="font-semibold text-slate-800">{{ $customer->c_name }}</span>
                            <span class="block text-xs text-slate-400">{{ $customer->c_phone }} · {{ $customer->c_address }}</span>
                        </td>
                        <td class="td max-w-[220px] truncate">{{ $customer->c_problem }}</td>
                        <td class="td"><x-status-badge :status="$customer->status" :label="$customer->status_label" /></td>
                        <td class="td">
                            <form method="POST" action="{{ route('customers.assign', $customer) }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                <select name="assigned_tec" class="input !w-auto" required>
                                    <option value="">টেকনিশিয়ান বাছুন</option>
                                    @foreach ($technicians as $technician)
                                        <option value="{{ $technician->id }}">{{ $technician->name }}</option>
                                    @endforeach
                                </select>
                                @if ($showMoney)
                                    <input name="price" type="number" min="0" class="input !w-28" placeholder="বিল (৳)">
                                @endif
                                <button type="submit" class="btn-primary !px-4 !py-2">অ্যাসাইন</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="td text-center text-slate-400" colspan="4">অ্যাসাইন বাকি কোনো বুকিং নেই। 🎉</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($customers->hasPages())
        <div class="border-t border-slate-100 px-5 py-3">{{ $customers->links() }}</div>
    @endif
</section>
@endsection
