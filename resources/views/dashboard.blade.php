
@extends('welcome')

@section('content')

<main class="mx-auto w-full max-w-[1600px] space-y-7 p-4 sm:p-6 lg:p-8">

    {{-- ================= PAGE HEADER ================= --}}
    <section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <div class="mb-2 text-xs text-slate-500">
                হোম <span class="mx-2">/</span> ড্যাশবোর্ড
            </div>

            <h2 class="text-2xl font-bold text-slate-800 sm:text-3xl">
                আজকের হিসাব
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                আজকের সব কাজ ও টাকা-পয়সার হিসাব এক নজরে দেখুন।
            </p>
        </div>

        <a href="{{ route('boking') }}"
           class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 sm:w-auto">

            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                 stroke-width="1.7" viewBox="0 0 24 24">
                <path d="M12 5v14M5 12h14"/>
            </svg>

            নতুন বুকিং করুন
        </a>

    </section>


    {{-- ================= STATISTICS CARDS ================= --}}

    @php
        $stats = [
            [
                'title' => 'আজকের মোট বুকিং',
                'value' => $ttbookings,
                'description' => 'আজকের সব বুকিং',
                'color' => 'blue',
                'icon' => 'calendar',
            ],
            [
                'title' => 'নতুন বুকিং',
                'value' => $uabookings,
                'description' => 'কাজ শুরু হয়নি',
                'color' => 'violet',
                'icon' => 'booking',
            ],
            [
                'title' => 'কাজ চলছে',
                'value' => $runingbookings,
                'description' => 'মিস্ত্রি কাজ করছেন',
                'color' => 'orange',
                'icon' => 'tool',
            ],
            [
                'title' => 'কাজ শেষ',
                'value' => $completbookings,
                'description' => 'সফলভাবে শেষ',
                'color' => 'green',
                'icon' => 'check',
            ],
            [
                'title' => 'আজকের মোট আয়',
                'value' => '৳ ২,৫০০',
                'description' => 'আজ জমা হয়েছে',
                'color' => 'emerald',
                'icon' => 'wallet',
            ],
            [
                'title' => 'বকেয়া টাকা',
                'value' => '৳ ৬,৫০০',
                'description' => 'এখনো পাওয়া বাকি',
                'color' => 'red',
                'icon' => 'clock',
            ],
        ];

        $colors = [
            'blue' => 'bg-blue-50 text-blue-600',
            'violet' => 'bg-violet-50 text-violet-600',
            'orange' => 'bg-orange-50 text-orange-600',
            'green' => 'bg-green-50 text-green-600',
            'emerald' => 'bg-emerald-50 text-emerald-600',
            'red' => 'bg-red-50 text-red-600',
        ];
    @endphp


    <section>

        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-800">
                আজকের সারসংক্ষেপ
            </h3>
        </div>

        {{-- Mobile: 1 | Tablet: 2 | Laptop: 3 | Large Desktop: 6 --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6">

            @foreach($stats as $stat)

                <div class="flex min-h-[155px] flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md sm:p-6">

                    <div class="flex items-start justify-between gap-3">

                        <h4 class="text-sm font-medium leading-6 text-slate-600">
                            {{ $stat['title'] }}
                        </h4>

                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $colors[$stat['color']] }}">

                            @if($stat['icon'] === 'calendar')

                                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                     stroke-width="1.7" viewBox="0 0 24 24">
                                    <rect x="4" y="5" width="16" height="16" rx="3"/>
                                    <path d="M8 3v4m8-4v4M4 11h16"/>
                                </svg>

                            @elseif($stat['icon'] === 'booking')

                                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                     stroke-width="1.7" viewBox="0 0 24 24">
                                    <rect x="3" y="7" width="18" height="14" rx="3"/>
                                    <path d="M8 7V4h8v3M12 10v8m-4-4h8"/>
                                </svg>

                            @elseif($stat['icon'] === 'tool')

                                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                     stroke-width="1.7" viewBox="0 0 24 24">
                                    <path d="M14 4a6 6 0 0 0-7 8L3 17a3 3 0 0 0 4 4l5-5a6 6 0 0 0 8-7l-4 4-5-5Z"/>
                                </svg>

                            @elseif($stat['icon'] === 'check')

                                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                     stroke-width="1.7" viewBox="0 0 24 24">
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>

                            @elseif($stat['icon'] === 'wallet')

                                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                     stroke-width="1.7" viewBox="0 0 24 24">
                                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                                    <path d="M3 9h18m-5 4h5v5h-5z"/>
                                </svg>

                            @else

                                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                     stroke-width="1.7" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3 2"/>
                                </svg>

                            @endif

                        </span>

                    </div>

                    <div>
                        <p class="text-3xl font-bold text-slate-800 sm:text-4xl">
                            {{ $stat['value'] }}
                        </p>

                        <p class="mt-2 text-xs text-slate-500 sm:text-sm">
                            {{ $stat['description'] }}
                        </p>
                    </div>

                </div>

            @endforeach

        </div>

    </section>


    {{-- ================= QUICK ACTIONS ================= --}}

    @php
        $actions = [
            [
                'title' => 'নতুন বুকিং',
                'description' => 'নতুন কাজের বুকিং নিন',
                'route' => 'boking',
                'color' => 'bg-blue-50 text-blue-600',
            ],
            [
                'title' => 'কাস্টমার যোগ করুন',
                'description' => 'নতুন কাস্টমারের তথ্য রাখুন',
                'route' => 'customer',
                'color' => 'bg-green-50 text-green-600',
            ],
            [
                'title' => 'কাজের তালিকা',
                'description' => 'সব কাজের অবস্থা দেখুন',
                'route' => 'jobs',
                'color' => 'bg-orange-50 text-orange-600',
            ],
            [
                'title' => 'টাকা জমা',
                'description' => 'জমা টাকার হিসাব লিখুন',
                'route' => 'account',
                'color' => 'bg-violet-50 text-violet-600',
            ],
        ];
    @endphp


    <section>

        <h3 class="mb-4 text-lg font-bold text-slate-800">
            দ্রুত কাজ করুন
        </h3>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            @foreach($actions as $action)

                <a href="{{ route($action['route']) }}"
                   class="group flex min-h-[100px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 transition hover:border-blue-300 hover:shadow-md">

                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $action['color'] }}">

                        <svg class="h-6 w-6" fill="none" stroke="currentColor"
                             stroke-width="1.7" viewBox="0 0 24 24">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>

                    </span>

                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-semibold text-slate-800 sm:text-base">
                            {{ $action['title'] }}
                        </span>

                        <span class="mt-1 block text-xs text-slate-500">
                            {{ $action['description'] }}
                        </span>
                    </span>

                    <svg class="h-5 w-5 shrink-0 text-slate-400 transition group-hover:translate-x-1 group-hover:text-blue-600"
                         fill="none" stroke="currentColor" stroke-width="1.7"
                         viewBox="0 0 24 24">
                        <path d="M5 12h14m-5-5 5 5-5 5"/>
                    </svg>

                </a>

            @endforeach

        </div>

    </section>


    {{-- ================= RECENT JOBS ================= --}}

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">

            <div class="flex flex-wrap items-center gap-3">

                <h3 class="text-lg font-bold text-slate-800">
                    সাম্প্রতিক কাজের তালিকা
                </h3>

                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                    {{ $twlist->count() }} টি কাজ
                </span>

            </div>

            <a href="{{ route('jobs') }}"
               class="inline-flex min-h-10 items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-700">

                সব কাজ দেখুন

                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                     stroke-width="1.7" viewBox="0 0 24 24">
                    <path d="M5 12h14m-5-5 5 5-5 5"/>
                </svg>

            </a>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full min-w-[750px] text-left text-sm">

                <thead class="bg-slate-50 text-slate-600">

                    <tr>
                        <th class="px-5 py-4 font-semibold">কাস্টমারের নাম</th>
                        <th class="px-5 py-4 font-semibold">মোবাইল নম্বর</th>
                        <th class="px-5 py-4 font-semibold">কাজের ধরন</th>
                        <th class="px-5 py-4 font-semibold">মিস্ত্রির নাম</th>
                        <th class="px-5 py-4 font-semibold">কাজের অবস্থা</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($twlist as $list)

                        <tr class="transition hover:bg-blue-50/40">

                            <td class="px-5 py-4">
                                <span class="font-semibold text-slate-800">
                                    {{ $list->c_name }}
                                </span>

                                <span class="mt-1 block text-xs text-slate-400">
                                    বুকিং #১০০৬
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $list->c_phone }}
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                {{ $list->c_problem }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $list->technician?->name ?? 'Not Assigned' }}
                            </td>

                            <td class="px-5 py-4">

                                <span class="inline-flex items-center gap-2 whitespace-nowrap rounded-md bg-blue-50 px-3 py-2 text-xs font-medium text-blue-700">

                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>

                                    {{ $list->statusname->s_name ?? 'N/A' }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500">
                                এখনো কোনো কাজ পাওয়া যায়নি।
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- ================= INFORMATION BANNER ================= --}}

    <section class="flex flex-col gap-4 rounded-xl border border-blue-100 bg-blue-50 p-5 sm:flex-row sm:items-center sm:justify-between">

        <div class="flex items-start gap-3">

            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-blue-600">

                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                     stroke-width="1.7" viewBox="0 0 24 24">
                    <path d="m5 12 4 4L19 6"/>
                </svg>

            </span>

            <div>
                <p class="text-sm font-semibold text-slate-800">
                    হিসাব থাকুক পরিষ্কার, কাজ হোক সহজ
                </p>

                <p class="mt-1 text-xs leading-5 text-slate-600 sm:text-sm">
                    কাজ শেষে অবস্থা বদলে দিন এবং জমা টাকার হিসাব লিখে রাখুন।
                </p>
            </div>

        </div>

        <a href="{{ route('account') }}"
           class="inline-flex min-h-10 items-center justify-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-800">

            হিসাব দেখুন

            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                 stroke-width="1.7" viewBox="0 0 24 24">
                <path d="M5 12h14m-5-5 5 5-5 5"/>
            </svg>

        </a>

    </section>


    {{-- ================= FOOTER ================= --}}

    <footer class="flex flex-col gap-2 border-t border-slate-200 pt-5 text-xs text-slate-500 sm:flex-row sm:justify-between">

        <span>© ২০২৬ কুল কেয়ার। সব কাজের সহজ হিসাব।</span>

        <span>তথ্য এই ব্রাউজারে রাখা হচ্ছে</span>

    </footer>

</main>

@endsection
