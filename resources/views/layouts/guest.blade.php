<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CoolCare · কুল কেয়ার</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-brand-600 via-brand-500 to-sky-400 p-4">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center text-white">
            <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/15 backdrop-blur">
                <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <path d="M12 2v20M3 7l18 10M3 17 21 7M8 4l4 3 4-3M8 20l4-3 4 3M3 11l4-2V5m14 6-4-2V5M3 13l4 2v4m14-6-4 2v4"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold">কুল কেয়ার</h1>
            <p class="mt-1 text-sm text-white/85">CoolCare সার্ভিস ম্যানেজমেন্ট</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-xl sm:p-8">
            {{ $slot }}
        </div>
    </div>
</div>
</body>
</html>
