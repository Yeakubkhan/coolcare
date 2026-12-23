<x-guest-layout>
    <h2 class="mb-1 text-xl font-bold text-slate-800">লগ ইন করুন</h2>
    <p class="mb-6 text-sm text-slate-500">আপনার অ্যাকাউন্ট দিয়ে প্রবেশ করুন।</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="label" for="email">ইমেইল</label>
            <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div>
            <label class="label" for="password">পাসওয়ার্ড</label>
            <input id="password" class="input" type="password" name="password" required autocomplete="current-password">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                মনে রাখুন
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-brand-600 hover:text-brand-700" href="{{ route('password.request') }}">পাসওয়ার্ড ভুলে গেছেন?</a>
            @endif
        </div>
        <button type="submit" class="btn-primary w-full py-3">লগ ইন</button>
    </form>
</x-guest-layout>
