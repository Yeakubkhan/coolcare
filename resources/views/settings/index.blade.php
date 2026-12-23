@extends('layouts.app')
@section('title', 'সেটিংস')
@section('content')
<h2 class="text-2xl font-bold text-slate-800">সেটিংস</h2>

<div class="card mx-auto max-w-2xl p-6">
    <h3 class="mb-4 font-bold text-slate-800">আমার অ্যাকাউন্ট</h3>
    <dl class="space-y-3 text-sm">
        <div class="flex justify-between border-b border-slate-100 pb-3"><dt class="text-slate-500">নাম</dt><dd class="font-semibold text-slate-800">{{ $user->name }}</dd></div>
        <div class="flex justify-between border-b border-slate-100 pb-3"><dt class="text-slate-500">ইমেইল</dt><dd class="font-semibold text-slate-800">{{ $user->email }}</dd></div>
        <div class="flex justify-between border-b border-slate-100 pb-3"><dt class="text-slate-500">রোল</dt><dd class="font-semibold text-slate-800">{{ $user->role_name ?? '—' }}</dd></div>
        <div class="flex justify-between"><dt class="text-slate-500">প্রতিষ্ঠান</dt><dd class="font-semibold text-slate-800">CoolCare · কুল কেয়ার</dd></div>
    </dl>
    <div class="mt-6 flex flex-wrap gap-2">
        <a href="{{ route('profile.edit') }}" class="btn-primary">প্রোফাইল এডিট করুন</a>
        <a href="{{ route('profile') }}" class="btn-secondary">আমার প্রোফাইল</a>
    </div>
    @if ($user->isStaff())
        <p class="mt-5 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-600">Staff হিসেবে আপনি কাস্টমার যোগ, টেকনিশিয়ান অ্যাসাইন ও স্ট্যাটাস আপডেট করতে পারবেন। টাকার হিসাব শুধু Admin দেখতে পারেন।</p>
    @endif
</div>
@endsection
