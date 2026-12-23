@extends('layouts.app')
@section('title', 'কাস্টমার এডিট')
@section('content')
<form method="POST" action="{{ route('customers.update', $customer) }}" class="card mx-auto max-w-3xl p-6">
    @csrf
    @method('PUT')
    <h2 class="mb-5 text-lg font-bold text-slate-800">{{ $customer->c_name }} — তথ্য এডিট</h2>
    @include('customers.partials.form')
    <div class="mt-6 flex gap-2">
        <button type="submit" class="btn-primary">আপডেট করুন</button>
        <a href="{{ route('customers.index') }}" class="btn-secondary">বাতিল</a>
    </div>
</form>
@endsection
