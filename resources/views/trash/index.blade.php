@extends('layouts.app')
@section('title', 'Trash')
@section('content')
<div>
    <h2 class="text-2xl font-bold text-slate-800">Trash</h2>
    <p class="text-sm text-slate-500">ডিলিট করা কাস্টমার ও ইউজার এখান থেকে restore বা স্থায়ীভাবে ডিলিট করুন। শুধু Super Admin এই পেজ দেখতে পারেন।</p>
</div>

<section class="card overflow-hidden">
    <h3 class="border-b border-slate-100 px-5 py-4 font-bold text-slate-800">ডিলিট করা কাস্টমার ({{ $customers->count() }})</h3>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px]">
            <thead class="bg-slate-50">
                <tr><th class="th">কাস্টমার</th><th class="th">স্ট্যাটাস</th><th class="th">ডিলিটের সময়</th><th class="th text-right">অ্যাকশন</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($customers as $customer)
                    <tr>
                        <td class="td">
                            <span class="font-semibold text-slate-800">{{ $customer->c_name }}</span>
                            <span class="block text-xs text-slate-400">{{ $customer->c_phone }}</span>
                        </td>
                        <td class="td"><x-status-badge :status="$customer->status" :label="$customer->status_label" /></td>
                        <td class="td">{{ $customer->deleted_at?->format('d M Y, h:i A') }}</td>
                        <td class="td">
                            <div class="flex justify-end gap-2">
                                <form method="POST" action="{{ route('trash.customers.restore', $customer->c_id) }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">Restore</button>
                                </form>
                                <form method="POST" action="{{ route('trash.customers.force-delete', $customer->c_id) }}"
                                      onsubmit="return confirm('স্থায়ীভাবে ডিলিট করলে আর ফেরত আনা যাবে না। নিশ্চিত?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100">স্থায়ী ডিলিট</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="td text-center text-slate-400" colspan="4">Trash-এ কোনো কাস্টমার নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="card overflow-hidden">
    <h3 class="border-b border-slate-100 px-5 py-4 font-bold text-slate-800">ডিলিট করা ইউজার ({{ $users->count() }})</h3>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px]">
            <thead class="bg-slate-50">
                <tr><th class="th">নাম</th><th class="th">ইমেইল</th><th class="th">রোল</th><th class="th">ডিলিটের সময়</th><th class="th text-right">অ্যাকশন</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $trashedUser)
                    <tr>
                        <td class="td font-semibold text-slate-800">{{ $trashedUser->name }}</td>
                        <td class="td">{{ $trashedUser->email }}</td>
                        <td class="td">{{ $trashedUser->role_name ?? '—' }}</td>
                        <td class="td">{{ $trashedUser->deleted_at?->format('d M Y, h:i A') }}</td>
                        <td class="td">
                            <div class="flex justify-end gap-2">
                                <form method="POST" action="{{ route('trash.users.restore', $trashedUser->id) }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">Restore</button>
                                </form>
                                <form method="POST" action="{{ route('trash.users.force-delete', $trashedUser->id) }}"
                                      onsubmit="return confirm('স্থায়ীভাবে ডিলিট করলে আর ফেরত আনা যাবে না। নিশ্চিত?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100">স্থায়ী ডিলিট</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="td text-center text-slate-400" colspan="5">Trash-এ কোনো ইউজার নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
