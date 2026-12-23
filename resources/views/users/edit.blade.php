@extends('layouts.app')
@section('title', 'ইউজার এডিট')
@section('content')
<form method="POST" action="{{ route('users.update', $user) }}" class="card mx-auto max-w-3xl p-6">
    @csrf
    @method('PUT')
    <h2 class="mb-5 text-lg font-bold text-slate-800">{{ $user->name }} — এডিট</h2>
    @include('users.partials.form')
    <div class="mt-6 flex gap-2">
        <button type="submit" class="btn-primary">আপডেট করুন</button>
        <a href="{{ route('users.index') }}" class="btn-secondary">বাতিল</a>
    </div>
</form>
@endsection
