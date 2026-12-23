@extends('layouts.app')
@section('title', 'আমার Dashboard')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">আমার কাজ</h2>
        <p class="text-sm text-slate-500">শুধু আপনার অ্যাসাইন করা কাজগুলোই এখানে দেখা যাচ্ছে।</p>
    </div>
    <a href="{{ route('jobs') }}" class="btn-primary">আমার সব কাজ</a>
</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-stat-card title="আজকের কাজ" :value="$stats['today_jobs']" color="blue"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg></x-stat-card>
    <x-stat-card title="বাকি কাজ" :value="$stats['pending']" hint="Pending / Assigned" color="violet"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg></x-stat-card>
    <x-stat-card title="কাজ চলছে" :value="$stats['running']" color="orange"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 7a4 4 0 0 1 5.6-3.6l-3 3 1.4 2.8 3-1A4 4 0 0 1 17 14L8.5 22.5a2.1 2.1 0 0 1-3-3L14 11"/></svg></x-stat-card>
    <x-stat-card title="শেষ করা কাজ" :value="$stats['completed']" color="green"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg></x-stat-card>
    <x-stat-card title="আমি জমা দিয়েছি" value="৳{{ number_format($stats['collected']) }}" color="green"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h13a1 1 0 0 1 1 1v2m0 0v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Zm13 5h.01"/></svg></x-stat-card>
    <x-stat-card title="আমার কাজে বকেয়া" value="৳{{ number_format($stats['due']) }}" color="red"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h13a1 1 0 0 1 1 1v2m0 0v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Zm13 5h.01"/></svg></x-stat-card>
</div>

@include('dashboard.partials.recent-jobs')
@endsection
