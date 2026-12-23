@extends('welcome')
@section('content')
<main class="mx-auto max-w-[1600px] p-5 md:p-7 lg:p-8">
          <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div>
              <div class="mb-2 text-xs text-slate-500">হোম <span class="mx-2">/</span> কাস্টমার</div>
              <h2 class="text-2xl font-bold md:text-[28px]">কাস্টমার তালিকা</h2>
              <p class="mt-2 text-sm text-slate-500">সহজেই আপনার প্রয়োজনীয় তথ্য দেখুন ও যোগ করুন।</p>
            </div>
            <a
              class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
              href="index.html"
              onclick="
                history.back();
                return false;
              "
              ><span>←</span> ফিরে যান</a
            >
          </div>
          <div class="mb-5 flex flex-wrap justify-between gap-3">
            <div class="relative w-full max-w-md">
              <svg
                aria-hidden="true"
                class="h-5 w-5 shrink-0 absolute left-3 top-3.5 text-slate-500"
                fill="none"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.7"
                viewBox="0 0 24 24"
              >
                <circle cx="10" cy="10" r="6"></circle>
                <path d="m15 15 6 6"></path></svg
              ><input
                aria-label="কাস্টমার খুঁজুন"
                class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 pl-11"
                placeholder="নাম বা মোবাইল নম্বর দিয়ে খুঁজুন"
                value=""
              />
            </div>
            <button type="button"
                onclick="openCustomerModal()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg">
                + নতুন কাস্টমার যোগ করুন
            </button>

            {{-- Start Modal  --}}
            <!-- Modal Background -->
            <div id="customerModal"
                class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-0 sm:p-4">

                <!-- Modal Box -->
                <div class="bg-white w-full h-full sm:h-auto sm:max-w-lg
                    sm:rounded-2xl shadow-xl overflow-y-auto">

                    <!-- Header -->
                    <div class="flex items-center justify-between p-5 border-b">
                        <div>
                            <h2 class="text-lg font-bold text-gray-800">
                                নতুন কাস্টমার যোগ করুন
                            </h2>
                            <p class="text-sm text-gray-500 mt-1">
                                কাস্টমারের তথ্য প্রদান করুন
                            </p>
                        </div>

                        <button type="button" onclick="closeCustomerModal()"
                            class="text-gray-500 hover:text-red-500 text-2xl">
                            &times;
                        </button>
                    </div>

                    <!-- Form -->
                    <form action="{{ route('add.customer') }}" method="POST"
                        class="p-5 space-y-4">
                        @csrf

                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                কাস্টমারের নাম <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="c_name"
                                value="{{ old('c_name') }}"
                                placeholder="নাম লিখুন"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3
                                focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            @error('c_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                মোবাইল নম্বর <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="c_phone"
                                value="{{ old('c_phone') }}"
                                placeholder="01XXXXXXXXX"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3
                                focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            @error('c_phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                ঠিকানা <span class="text-red-500">*</span>
                            </label>
                            <textarea name="c_address" rows="2"
                                placeholder="কাস্টমারের ঠিকানা লিখুন"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3
                                focus:ring-2 focus:ring-blue-500 focus:outline-none resize-none">{{ old('c_address') }}</textarea>
                            @error('c_address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <!-- Problems -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                সমস্যা <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="c_problem"
                                value="{{ old('c_problem') }}"
                                placeholder="কাস্টমারের সমস্যা লিখুন"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3
                                focus:ring-2 focus:ring-blue-500 focus:outline-none resize-none"></textarea>
                            @error('c_problem')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex flex-col-reverse sm:flex-row gap-3 pt-3">
                            <button type="button" onclick="closeCustomerModal()"
                                class="w-full sm:w-1/2 border border-gray-300
                                text-gray-700 py-3 rounded-lg hover:bg-gray-100">
                                বাতিল
                            </button>

                            <button type="submit"
                                class="w-full sm:w-1/2 bg-blue-600 text-white
                                py-3 rounded-lg hover:bg-blue-700">
                                কাস্টমার সংরক্ষণ করুন
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            {{-- Modal end  --}}

          </div>
          <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($customer as $data)
             <button
              class="rounded-xl border border-slate-200 bg-white p-5 text-left hover:border-blue-400 focus-visible:ring-2 focus-visible:ring-blue-600"
            >
              <div class="mb-4 flex items-center gap-3">
                <span class="rounded-full bg-blue-50 p-3 text-blue-700"
                  ><svg
                    aria-hidden="true"
                    class="h-5 w-5 shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.7"
                    viewBox="0 0 24 24"
                  >
                    <circle cx="9" cy="8" r="3"></circle>
                    <path d="M3 21v-3a6 6 0 0 1 12 0v3M16 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 5v2"></path></svg
                ></span>
                <h3 class="font-semibold">{{ $data->c_name }}</h3>
              </div>
              <p class="text-sm text-slate-600"><span class="font-bold">ফোন নাম্বার : </span>{{ $data->c_phone }}</p>
              <p class="mt-2 text-sm text-slate-600"><span class="font-bold">ঠিকানা : </span>{{ $data->c_address }}</p>
              <p class="mt-2 text-sm text-slate-600"><span class="font-bold">সমস্যা : </span>{{ $data->c_problem }}</p>
              <p class="mt-4 border-t border-slate-100 pt-3 text-sm text-blue-700">
                আগের কাজ ও বিস্তারিত দেখুন →</p>
              </button>
            @endforeach
          </div>
          <footer
            class="mt-8 flex flex-wrap justify-between gap-2 border-t border-slate-200/80 pt-5 text-xs text-slate-500"
          >
            <span>© ২,০২৬ কুল কেয়ার। সব কাজের সহজ হিসাব।</span
            ><span class="flex items-center gap-1.5"
              ><span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>তথ্য এই ব্রাউজারে রাখা হচ্ছে</span
            >
          </footer>
        </main>


     <script>
    const modal = document.getElementById('customerModal');

    function openCustomerModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeCustomerModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    // Outside click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeCustomerModal();
        }
    });

    // ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCustomerModal();
        }
    });
</script>
<!-- Error Asle Abar modal open hobe -->
@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        openCustomerModal();
    });
</script>
@endif
@endsection('content')