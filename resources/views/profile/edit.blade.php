@extends('layouts.app')
@section('title', 'প্রোফাইল এডিট')
@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <section class="card p-6">
        <h2 class="mb-1 font-bold text-slate-800">প্রোফাইলের তথ্য</h2>
        <p class="mb-5 text-sm text-slate-500">নাম ও ইমেইল পরিবর্তন করুন।</p>
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="label" for="name">নাম</label>
                <input id="name" name="name" class="input" value="{{ old('name', $user->name) }}" required>
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>
            <div>
                <label class="label" for="email">ইমেইল</label>
                <input id="email" name="email" type="email" class="input" value="{{ old('email', $user->email) }}" required>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>
            <button type="submit" class="btn-primary">সেভ করুন</button>
            @if (session('status') === 'profile-updated')
                <span class="ml-2 text-sm font-medium text-emerald-600">সেভ হয়েছে।</span>
            @endif
        </form>
    </section>

    <section class="card p-6">
        <h2 class="mb-1 font-bold text-slate-800">পাসওয়ার্ড পরিবর্তন</h2>
        <p class="mb-5 text-sm text-slate-500">নিরাপত্তার জন্য শক্তিশালী পাসওয়ার্ড ব্যবহার করুন।</p>
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="label" for="current_password">বর্তমান পাসওয়ার্ড</label>
                <input id="current_password" name="current_password" type="password" class="input" autocomplete="current-password">
                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
            </div>
            <div>
                <label class="label" for="password">নতুন পাসওয়ার্ড</label>
                <input id="password" name="password" type="password" class="input" autocomplete="new-password">
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
            </div>
            <div>
                <label class="label" for="password_confirmation">নতুন পাসওয়ার্ড আবার লিখুন</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="input" autocomplete="new-password">
            </div>
            <button type="submit" class="btn-primary">পাসওয়ার্ড বদলান</button>
            @if (session('status') === 'password-updated')
                <span class="ml-2 text-sm font-medium text-emerald-600">বদলানো হয়েছে।</span>
            @endif
        </form>
    </section>

    <section class="card border-red-200 p-6" x-data="{ confirming: false }">
        <h2 class="mb-1 font-bold text-red-700">অ্যাকাউন্ট ডিলিট</h2>
        <p class="mb-5 text-sm text-slate-500">অ্যাকাউন্ট ডিলিট করলে লগ ইন করতে পারবেন না। Super Admin চাইলে Trash থেকে restore করতে পারবেন।</p>
        <button type="button" class="btn-danger" x-show="!confirming" @click="confirming = true">অ্যাকাউন্ট ডিলিট করুন</button>
        <form x-show="confirming" x-cloak method="POST" action="{{ route('profile.destroy') }}" class="space-y-4">
            @csrf
            @method('DELETE')
            <div>
                <label class="label" for="delete_password">নিশ্চিত করতে পাসওয়ার্ড লিখুন</label>
                <input id="delete_password" name="password" type="password" class="input">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-danger">হ্যাঁ, ডিলিট করুন</button>
                <button type="button" class="btn-secondary" @click="confirming = false">বাতিল</button>
            </div>
        </form>
    </section>
</div>
@endsection
