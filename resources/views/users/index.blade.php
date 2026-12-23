@extends('layouts.app')
@section('title', 'ইউজার')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-2xl font-bold text-slate-800">ইউজার তালিকা</h2>
    <a href="{{ route('users.create') }}" class="btn-primary">+ নতুন ইউজার</a>
</div>

<section class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[720px]">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">নাম</th>
                    <th class="th">ইমেইল</th>
                    <th class="th">রোল</th>
                    <th class="th text-right">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($users as $listedUser)
                    <tr class="hover:bg-slate-50">
                        <td class="td font-semibold text-slate-800">{{ $listedUser->name }}</td>
                        <td class="td">{{ $listedUser->email }}</td>
                        <td class="td">
                            <span class="inline-flex rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700">{{ $listedUser->role_name ?? '—' }}</span>
                        </td>
                        <td class="td">
                            <div class="flex items-center justify-end gap-2">
                                @if (auth()->user()->isSuperAdmin() || ! $listedUser->isSuperAdmin())
                                    <a href="{{ route('users.edit', $listedUser) }}" class="rounded-lg bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 hover:bg-brand-100">এডিট</a>
                                    @if (auth()->id() !== $listedUser->id)
                                        <form method="POST" action="{{ route('users.destroy', $listedUser) }}"
                                              onsubmit="return confirm('এই ইউজার ডিলিট করবেন?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100">ডিলিট</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($users->hasPages())
        <div class="border-t border-slate-100 px-5 py-3">{{ $users->links() }}</div>
    @endif
</section>
@endsection
