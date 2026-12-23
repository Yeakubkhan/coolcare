@extends('layouts.app')
@section('title', 'Super Admin Dashboard')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">সবকিছু এক নজরে</h2>
        <p class="text-sm text-slate-500">Super Admin — সব বুকিং, টাকার হিসাব ও Trash আপনার হাতে।</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('customers.create') }}" class="btn-primary">+ নতুন কাস্টমার</a>
        <a href="{{ route('trash') }}" class="btn-secondary">Trash ({{ $stats['trash_count'] }})</a>
    </div>
</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-stat-card title="আজকের বুকিং" :value="$stats['today_bookings']" color="blue"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg></x-stat-card>
    <x-stat-card title="Pending" :value="$stats['pending']" hint="টেকনিশিয়ান অ্যাসাইন বাকি" color="violet"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg></x-stat-card>
    <x-stat-card title="কাজ চলছে" :value="$stats['running']" color="orange"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 7a4 4 0 0 1 5.6-3.6l-3 3 1.4 2.8 3-1A4 4 0 0 1 17 14L8.5 22.5a2.1 2.1 0 0 1-3-3L14 11"/></svg></x-stat-card>
    <x-stat-card title="আজ শেষ হয়েছে" :value="$stats['completed_today']" color="green"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg></x-stat-card>
    <x-stat-card title="মোট বিল" value="৳{{ number_format($stats['billed']) }}" color="slate"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h13a1 1 0 0 1 1 1v2m0 0v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Zm13 5h.01"/></svg></x-stat-card>
    <x-stat-card title="মোট জমা" value="৳{{ number_format($stats['collected']) }}" color="green"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h13a1 1 0 0 1 1 1v2m0 0v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Zm13 5h.01"/></svg></x-stat-card>
    <x-stat-card title="মোট বকেয়া" value="৳{{ number_format($stats['due']) }}" color="red"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h13a1 1 0 0 1 1 1v2m0 0v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Zm13 5h.01"/></svg></x-stat-card>
    <x-stat-card title="Trash-এ আছে" :value="$stats['trash_count']" hint="restore করা যাবে" color="slate"><svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M9 7V4h6v3m-8 0 1 13h8l1-13"/></svg></x-stat-card>
</div>

@include('dashboard.partials.recent-jobs')
@endsection
