@extends('welcome')

@section('content')
<main class="mx-auto max-w-[1600px] p-5 md:p-7 lg:p-8">
          <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div>
              <div class="mb-2 text-xs text-slate-500">হোম <span class="mx-2">/</span> সেটিংস</div>
              <h2 class="text-2xl font-bold md:text-[28px]">সেটিংস</h2>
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
          <div class="max-w-2xl space-y-5">
            <form class="rounded-xl border border-slate-200 bg-white p-6">
              <h3 class="mb-5 text-lg font-semibold">দোকানের তথ্য</h3>
              <label class="flex flex-col gap-2 text-sm font-medium text-slate-700"
                >দোকানের নাম<input
                  class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                  name="business"
                  required=""
                  value="কুল কেয়ার"
              /></label>
              <div class="mt-5">
                <button
                  class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 bg-[#1976D2] text-white hover:bg-blue-700"
                  type="submit"
                >
                  সংরক্ষণ করুন
                </button>
              </div>
            </form>
            <div class="rounded-xl border border-slate-200 bg-white p-6">
              <h3 class="mb-3 text-lg font-semibold">মিস্ত্রির কাজ দেখুন</h3>
              <p class="mb-4 text-sm leading-7 text-slate-600">
                এটি শুধু প্রিভিউ, আসল লগইন নয়। মিস্ত্রি বাছলে শুধু তার কাজ দেখা যাবে। তথ্য এই ব্রাউজারেই থাকে; অন্য যন্ত্রে যায় না।
              </p>
              <label class="flex flex-col gap-2 text-sm font-medium text-slate-700"
                >কার কাজ দেখবেন?<select
                  class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                >
                  <option selected="">সবার কাজ</option>
                  <option value="1">মোঃ সোহেল রানা</option>
                  <option value="2">মোঃ কামাল হোসেন</option>
                  <option value="3">মোঃ জাহিদ হাসান</option>
                </select></label
              >
            </div>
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
@endsection