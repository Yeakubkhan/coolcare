@extends('layouts.app')
@section('title', 'নতুন ইউজার')
@section('content')
<form method="POST" action="{{ route('users.store') }}" class="card mx-auto max-w-3xl p-6">
    @csrf
    <h2 class="mb-5 text-lg font-bold text-slate-800">নতুন ইউজার তৈরি করুন</h2>
    @include('users.partials.form', ['user' => null])
    <div class="mt-6 flex gap-2">
        <button type="submit" class="btn-primary">তৈরি করুন</button>
        <a href="{{ route('users.index') }}" class="btn-secondary">বাতিল</a>
    </div>
</form>
@endsection
