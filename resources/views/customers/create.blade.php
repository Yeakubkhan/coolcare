@extends('layouts.app')
@section('title', 'নতুন কাস্টমার')
@section('content')
<form method="POST" action="{{ route('customers.store') }}" class="card mx-auto max-w-3xl p-6">
    @csrf
    <h2 class="mb-5 text-lg font-bold text-slate-800">নতুন কাস্টমার যোগ করুন</h2>
    @include('customers.partials.form', ['customer' => null])
    <div class="mt-6 flex gap-2">
        <button type="submit" class="btn-primary">সেভ করুন</button>
        <a href="{{ route('customers.index') }}" class="btn-secondary">বাতিল</a>
    </div>
</form>
@endsection
