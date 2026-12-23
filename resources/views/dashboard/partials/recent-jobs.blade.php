{{-- Expects: $recentJobs, $showMoney --}}
<section class="card overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
        <h2 class="font-bold text-slate-800">সাম্প্রতিক কাজ</h2>
        @if (auth()->user()->isAdminOrSuperAdmin() || auth()->user()->isTechnician())
            <a href="{{ route('jobs') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">সব কাজ দেখুন →</a>
        @else
            <a href="{{ route('customers.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">সব কাস্টমার দেখুন →</a>
        @endif
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[640px]">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">কাস্টমার</th>
                    <th class="th">সমস্যা</th>
                    <th class="th">টেকনিশিয়ান</th>
                    <th class="th">স্ট্যাটাস</th>
                    @if ($showMoney)
                        <th class="th text-right">বিল / জমা / বকেয়া</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($recentJobs as $job)
                    <tr class="hover:bg-slate-50">
                        <td class="td">
                            <span class="font-semibold text-slate-800">{{ $job->c_name }}</span>
                            <span class="block text-xs text-slate-400">{{ $job->c_phone }}</span>
                        </td>
                        <td class="td max-w-[220px] truncate">{{ $job->c_problem }}</td>
                        <td class="td">{{ $job->technician?->name ?? '—' }}</td>
                        <td class="td"><x-status-badge :status="$job->status" :label="$job->status_label" /></td>
                        @if ($showMoney)
                            <td class="td text-right whitespace-nowrap">
                                ৳{{ number_format($job->price ?? 0) }} / ৳{{ number_format($job->paid_amount) }} /
                                <span class="font-semibold {{ $job->due_amount > 0 ? 'text-red-600' : 'text-emerald-600' }}">৳{{ number_format($job->due_amount) }}</span>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td class="td text-center text-slate-400" colspan="5">এখনো কোনো কাজ নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
