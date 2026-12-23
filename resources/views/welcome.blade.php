<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ড্যাশবোর্ড') · কুল কেয়ার</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @php
        $menus = [
            [
                'name' => 'ড্যাশবোর্ড',
                'route' => 'dashboard',
                'icon' => '<path d="m3 10 9-7 9 7v10H3z"/><path d="M9 20v-8h6v8"/>'
            ],
            [
                'name' => 'কাস্টমার',
                'route' => 'customer',
                'icon' => '<circle cx="9" cy="8" r="3"/><path d="M3 21v-3a6 6 0 0 1 12 0v3m1-16a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 5v2"/>'
            ],
            [
                'name' => 'নতুন বুকিং',
                'route' => 'boking',
                'icon' => '<rect x="4" y="5" width="16" height="16" rx="3"/><path d="M8 3v4m8-4v4M4 11h16m-8 3v4m-2-2h4"/>'
            ],
            [
                'name' => 'কাজের তালিকা',
                'route' => 'jobs',
                'icon' => '<rect x="3" y="7" width="18" height="14" rx="3"/><path d="M8 7V4h8v3M3 12h18m-9 0v4"/>'
            ],
            [
                'name' => 'মিস্ত্রি',
                'route' => 'technician',
                'icon' => '<path d="M14 4a6 6 0 0 0-7 8L3 17a3 3 0 0 0 4 4l5-5a6 6 0 0 0 8-7l-4 4-5-5Z"/>'
            ],
            [
                'name' => 'টাকার হিসাব',
                'route' => 'account',
                'icon' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 9h18m-5 4h5v5h-5z"/>'
            ],
            [
                'name' => 'আগের কাজ',
                'route' => 'history',
                'icon' => '<path d="M3 11a9 9 0 1 1 2 7M3 4v7h7m2-5v6l4 2"/>'
            ],
            [
                'name' => 'সেটিংস',
                'route' => 'settings',
                'icon' => '<path d="m9 3-1 3-3 1-2 4 2 2v4l4 2 3-1 3 1 4-2v-4l2-2-2-4-3-1-1-3Z"/><circle cx="12" cy="12" r="3"/>'
            ],
        ];
    @endphp

    <div class="min-h-screen overflow-x-hidden bg-[#F5F7FA] font-sans text-slate-800">

        {{-- Mobile overlay --}}
        <div id="sidebar-overlay" class="hidden fixed inset-0 z-40"></div>

        {{-- Sidebar --}}
        <aside
            id="sidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-[250px] flex-col
                   border-r border-slate-200/80 bg-white transition-transform
                   lg:translate-x-0 -translate-x-full"
        >
            {{-- Logo --}}
            <div class="flex h-24 items-center gap-3 px-7">
                <div class="flex h-11 w-11 items-center justify-center
                            rounded-xl bg-[#1976D2] text-white">
                    <svg class="h-7 w-7" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20M3 7l18 10M3 17 21 7
                                 M8 4l4 3 4-3M8 20l4-3 4 3
                                 M3 11l4-2V5m14 6-4-2V5
                                 M3 13l4 2v4m14-6-4 2v4"/>
                    </svg>
                </div>

                <div>
                    <h1 class="text-2xl font-bold text-[#1976D2]">
                        কুল কেয়ার
                    </h1>
                    <p class="mt-0.5 text-xs text-slate-500">
                        আপনার সেবায়, সবসময়
                    </p>
                </div>
            </div>

            <div class="px-7 pb-3 pt-6 text-xs text-slate-500">
                মূল মেনু
            </div>

            {{-- Dynamic navigation --}}
            <nav aria-label="মূল মেনু" class="space-y-2 px-4">
                @foreach($menus as $menu)
                    @php
                        $isActive = request()->routeIs($menu['route']);
                    @endphp

                    <a
                        href="{{ route($menu['route']) }}"
                        class="flex min-h-[51px] w-full items-center gap-3
                               rounded-lg px-4 text-base transition-colors
                               focus-visible:ring-2 focus-visible:ring-blue-600
                               {{ $isActive
                                   ? 'bg-[#EAF4FF] font-semibold text-[#1976D2]'
                                   : 'text-slate-600 hover:bg-slate-50' }}"
                        @if($isActive) aria-current="page" @endif
                    >
                        <svg
                            aria-hidden="true"
                            class="h-5 w-5 shrink-0"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            {!! $menu['icon'] !!}
                        </svg>

                        {{ $menu['name'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Sidebar footer --}}
            <div class="mx-5 mb-5 mt-auto rounded-xl border
                        border-blue-100 bg-blue-50/60 p-4">
                <p class="mb-2 font-medium text-blue-700">
                    সহজ সেবা, সহজ হিসাব
                </p>
                <p class="text-sm text-slate-600">
                    প্রতিদিনের সব কাজ গুছিয়ে রাখুন এক জায়গায়।
                </p>
            </div>

            <div class="border-t border-slate-100 px-6 py-4
                        text-xs text-slate-500">
                কুল কেয়ার · আপনার কাজের সঙ্গী
            </div>
        </aside>

        {{-- Main content --}}
        <div class="lg:ml-[250px]">

            {{-- Header --}}
            <header class="flex min-h-20 items-center justify-between gap-3
                           border-b border-slate-200/70 bg-white px-5 lg:px-8">

                <div class="flex items-center gap-3">
                    <button
                        id="menu-open"
                        type="button"
                        aria-label="মেনু খুলুন"
                        aria-controls="sidebar"
                        aria-expanded="false"
                        class="rounded-lg p-2 text-slate-600 lg:hidden"
                    >
                        <svg class="h-6 w-6" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.7" stroke-linecap="round">
                            <path d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <span class="text-sm text-slate-500">
                        আপনার কাজের সহজ সমাধান
                    </span>
                </div>

                {{-- User profile --}}
                <a href="{{ route('profile') }}" class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center
                                rounded-full bg-blue-100 font-semibold text-blue-700">
                        {{ mb_substr(Auth::user()->name, 0, 1) }}
                    </div>

                    <div class="hidden md:block">
                        <p class="text-sm font-semibold">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="mt-0.5 text-xs text-slate-500">
                            {{ Auth::user()->role?->role_name ?? 'No Role' }}
                        </p>
                    </div>
                </a>
            </header>

            {{-- Each page's content --}}
            <main class="p-4 md:p-7">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Mobile sidebar interaction --}}
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const menuButton = document.getElementById('menu-open');

        function setSidebarOpen(open) {
            sidebar.classList.toggle('-translate-x-full', !open);
            overlay.classList.toggle('hidden', !open);
            menuButton.setAttribute('aria-expanded', String(open));
        }

        menuButton.addEventListener('click', () => setSidebarOpen(true));
        overlay.addEventListener('click', () => setSidebarOpen(false));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setSidebarOpen(false);
            }
        });
    </script>
</body>
</html>