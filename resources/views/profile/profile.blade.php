@extends('layouts.app')
@section('title', 'আমার প্রোফাইল')
@section('content')
@php $user = auth()->user(); @endphp
<div class="card mx-auto max-w-2xl p-6">
    <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:text-left">
        @if ($user->profile_photo_url)
            <img src="{{ asset('storage/'.$user->profile_photo_url) }}" alt="" class="h-24 w-24 rounded-full object-cover">
        @else
            <span class="flex h-24 w-24 items-center justify-center rounded-full bg-brand-100 text-3xl font-bold text-brand-700">{{ mb_substr($user->name, 0, 1) }}</span>
        @endif
        <div>
            <h2 class="text-2xl font-bold text-slate-800">{{ $user->name }}</h2>
            <p class="text-sm text-slate-500">{{ $user->email }}</p>
            <span class="mt-2 inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700">{{ $user->role_name ?? 'User' }}</span>
        </div>
    </div>

    <form method="POST" action="{{ route('image.upload') }}" enctype="multipart/form-data" class="mt-6 flex flex-wrap items-center gap-2">
        @csrf
        <input type="file" name="photo" accept="image/*" class="input !w-auto" required>
        <button type="submit" class="btn-secondary">ছবি আপলোড</button>
    </form>
    <x-input-error :messages="$errors->get('photo')" class="mt-2" />

    <div class="mt-6 flex flex-wrap gap-2">
        <a href="{{ route('profile.edit') }}" class="btn-primary">প্রোফাইল এডিট</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-danger">লগ আউট</button>
        </form>
    </div>
</div>
@endsection
