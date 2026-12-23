
@extends('welcome')

@section('content')

<div class="max-w-4xl mx-auto p-4 md:p-7">

    <!-- Page Header -->
    <div class="mb-7">
        <h1 class="text-2xl font-bold text-slate-800">
            My Profile
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Manage your personal information and account security.
        </p>
    </div>

    <div class="space-y-5">

        <!-- Profile Picture -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 md:p-7">

            <div class="mb-5">
                <h2 class="text-lg font-bold text-slate-800">
                    Profile Picture
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Update your profile photo.
                </p>
            </div>

            <div class="flex items-center gap-5">

                <img
                    id="profilePreview"
                    @if(auth()->user()->profile_photo_url)
                        src="{{ asset('storage/' . auth()->user()->profile_photo_url) }}" alt="Profile Photo" width="100"
                    @endif
                    alt="Profile"
                    class="w-24 h-24 rounded-full object-cover border border-slate-200">

                <div>
                    <form method="POST" action="{{ route('image.upload') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                        @csrf

                        <div class="flex items-center gap-4">
                            <input
                                type="file"
                                name="photo"
                                accept="image/*"
                                required
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200"
                            >
                        </div>

                        @error('photo')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <div class="flex items-center gap-4">
                            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-xs uppercase tracking-widest hover:bg-gray-700">
                                Save Photo
                            </button>

                            @if (session('status') === 'profile-photo-updated')
                                <p class="text-sm text-gray-600">Saved.</p>
                            @endif
                        </div>
                    </form>
                </div>

            </div>
        </div>


         <!-- Professional Information -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 md:p-7">

            <div class="flex items-center justify-between py-6">

                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Professional Information
                    </h2>
                </div>

                <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1.5 rounded-lg">
                    Personal Info
                </span>

            </div>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Professional Information
                    </h2>
                </div>
            </div>
        </div>



            {{-- logout --}}
        <div class="bg-white border border-slate-200 rounded-xl p-5 md:p-7">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                <div class="flex items-center gap-4">

                    <div class="w-12 h-12 rounded-lg bg-red-50 flex items-center justify-center">

                        <svg class="w-6 h-6 text-red-600"
                            fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>

                    </div>

                    <div>
                        <h2 class="text-base font-bold text-slate-800">
                            Logout
                        </h2>
                        <p class="text-sm text-slate-500 mt-1">
                            Sign out from your account.
                        </p>
                    </div>

                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full sm:w-auto border border-red-200 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors cursor-pointer ">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
