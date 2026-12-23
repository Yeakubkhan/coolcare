<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · CoolCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php
    $user = auth()->user();
    $menus = [
        ['name' => 'ড্যাশবোর্ড', 'route' => 'dashboard', 'show' => true,
         'icon' => '<path d="m3 10 9-7 9 7v10H3z"/><path d="M9 20v-8h6v8"/>'],
        ['name' => 'কাস্টমার', 'route' => 'customers.index', 'show' => $user->isAdminOrSuperAdmin() || $user->isStaff(),
         'icon' => '<circle cx="9" cy="8" r="3"/><path d="M3 21v-3a6 6 0 0 1 12 0v3m1-16a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 5v2"/>'],
        ['name' => 'বুকিং', 'route' => 'booking', 'show' => $user->isAdminOrSuperAdmin() || $user->isStaff(),
         'icon' => '<rect x="4" y="5" width="16" height="16" rx="3"/><path d="M8 3v4m8-4v4M4 11h16m-8 3v4m-2-2h4"/>'],
        ['name' => $user->isTechnician() ? 'আমার কাজ' : 'কাজের তালিকা', 'route' => 'jobs',
         'show' => $user->isAdminOrSuperAdmin() || $user->isTechnician(),
         'icon' => '<rect x="3" y="7" width="18" height="14" rx="3"/><path d="M8 7V4h8v3M3 12h18m-9 0v4"/>'],
        ['name' => 'টেকনিশিয়ান', 'route' => 'technicians', 'show' => $user->isAdminOrSuperAdmin() || $user->isStaff(),
         'icon' => '<path d="M14 4a6 6 0 0 0-7 8L3 17a3 3 0 0 0 4 4l5-5a6 6 0 0 0 8-7l-4 4-5-5Z"/>'],
        ['name' => 'টাকার হিসাব', 'route' => 'account', 'show' => $user->isAdminOrSuperAdmin(),
         'icon' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 9h18m-5 4h5v5h-5z"/>'],
        ['name' => 'আগের কাজ', 'route' => 'history', 'show' => $user->isAdminOrSuperAdmin(),
         'icon' => '<path d="M3 11a9 9 0 1 1 2 7M3 4v7h7m2-5v6l4 2"/>'],
        ['name' => 'ইউজার', 'route' => 'users.index', 'show' => $user->isAdminOrSuperAdmin(),
         'icon' => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/>'],
        ['name' => 'Trash', 'route' => 'trash', 'show' => $user->isSuperAdmin(),
         'icon' => '<path d="M4 7h16M9 7V4h6v3m-8 0 1 13h8l1-13M10 11v6m4-6v6"/>'],
        ['name' => 'সেটিংস', 'route' => 'settings', 'show' => true,
         'icon' => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3M5 5l2 2m10 10 2 2M19 5l-2 2M7 17l-2 2"/>'],
    ];
@endphp

<div x-data="{ sidebarOpen: false }" class="min-h-screen">
    {{-- Mobile overlay --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:translate-x-0">
        <a href="{{ route('dashboard') }}" class="flex h-20 items-center gap-3 px-6">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-600 text-white">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <path d="M12 2v20M3 7l18 10M3 17 21 7M8 4l4 3 4-3M8 20l4-3 4 3M3 11l4-2V5m14 6-4-2V5M3 13l4 2v4m14-6-4 2v4"/>
                </svg>
            </span>
            <span>
                <span class="block text-xl font-bold text-brand-600">কুল কেয়ার</span>
                <span class="block text-xs text-slate-500">CoolCare · সার্ভিস ম্যানেজমেন্ট</span>
            </span>
        </a>

        <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-2" aria-label="মূল মেনু">
            @foreach ($menus as $menu)
                @continue(! $menu['show'])
                @php $isActive = request()->routeIs($menu['route']) || request()->routeIs(str_replace('.index', '.*', $menu['route'])); @endphp
                <a href="{{ route($menu['route']) }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-[15px] transition {{ $isActive ? 'bg-brand-50 font-semibold text-brand-700' : 'text-slate-600 hover:bg-slate-50' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $menu['icon'] !!}</svg>
                    {{ $menu['name'] }}
                </a>
            @endforeach
        </nav>

        <div class="border-t border-slate-100 p-4">
            <a href="{{ route('profile') }}" class="flex items-center gap-3 rounded-xl px-2 py-1.5 hover:bg-slate-50">
                @if ($user->profile_photo_url)
                    <img src="{{ asset('storage/'.$user->profile_photo_url) }}" alt="" class="h-10 w-10 rounded-full object-cover">
                @else
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-100 font-bold text-brand-700">{{ mb_substr($user->name, 0, 1) }}</span>
                @endif
                <span class="min-w-0">
                    <span class="block truncate text-sm font-semibold text-slate-800">{{ $user->name }}</span>
                    <span class="block text-xs text-slate-500">{{ $user->role_name ?? 'User' }}</span>
                </span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="w-full rounded-xl px-4 py-2 text-left text-sm font-medium text-red-600 transition hover:bg-red-50">
                    লগ আউট
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="lg:pl-64">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6 lg:px-8">
            <button @click="sidebarOpen = true" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="মেনু">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="text-lg font-bold text-slate-800">@yield('title', 'Dashboard')</h1>
            <span class="ml-auto hidden rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 sm:inline-block">{{ $user->role_name ?? 'User' }}</span>
        </header>

        <main class="mx-auto w-full max-w-[1500px] space-y-6 p-4 sm:p-6 lg:p-8">
            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
            {{ $slot ?? '' }}
        </main>
    </div>
</div>
</body>
</html>
