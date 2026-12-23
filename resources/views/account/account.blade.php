@extends('welcome')

@section('content')
<main class="mx-auto max-w-[1600px] p-5 md:p-7 lg:p-8">
          <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div>
              <div class="mb-2 text-xs text-slate-500">হোম <span class="mx-2">/</span> টাকার হিসাব</div>
              <h2 class="text-2xl font-bold md:text-[28px]">টাকার হিসাব</h2>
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
          <div class="mb-6 grid gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-6">
              <p class="text-sm text-slate-600">মোট সার্ভিস চার্জ</p>
              <h3 class="mt-3 text-3xl font-semibold text-blue-700">৳ ৯,০০০</h3>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-6">
              <p class="text-sm text-slate-600">জমা টাকা</p>
              <h3 class="mt-3 text-3xl font-semibold text-blue-700">৳ ২,৫০০</h3>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-6">
              <p class="text-sm text-slate-600">বাকি টাকা</p>
              <h3 class="mt-3 text-3xl font-semibold text-blue-700">৳ ৬,৫০০</h3>
            </div>
          </div>
          <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-slate-600">হাতে নেওয়া টাকা এখানে লিখুন। এটি অনলাইন পেমেন্ট নয়।</p>
            <div class="flex gap-2">
              <button
                aria-pressed="false"
                class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 border border-slate-200 bg-white"
              >
                বাকি টাকা দেখুন</button
              ><button
                class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 bg-[#1976D2] text-white hover:bg-blue-700"
                type="button"
              >
                টাকা জমা লিখুন
              </button>
            </div>
          </div>
          <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="w-full min-w-[650px] text-left text-sm">
              <thead class="bg-slate-50">
                <tr>
                  <th class="p-4 font-medium">কাস্টমারের নাম</th>
                  <th class="p-4 font-medium">কাজ</th>
                  <th class="p-4 font-medium">সার্ভিস চার্জ</th>
                  <th class="p-4 font-medium">জমা</th>
                  <th class="p-4 font-medium">বাকি</th>
                  <th class="p-4 font-medium"></th>
                </tr>
              </thead>
              <tbody>
                <tr class="border-t border-slate-100">
                  <td class="p-4">মোহাম্মদ রফিকুল ইসলাম</td>
                  <td class="p-4">এসি · #১,০০৬</td>
                  <td class="p-4">৳ ১,৫০০</td>
                  <td class="p-4 text-green-700">৳ ০</td>
                  <td class="p-4 text-red-700">৳ ১,৫০০</td>
                  <td class="p-3">
                    <button
                      class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
                      type="button"
                    >
                      জমা লিখুন
                    </button>
                  </td>
                </tr>
                <tr class="border-t border-slate-100">
                  <td class="p-4">নাসরিন আক্তার</td>
                  <td class="p-4">ফ্রিজ · #১,০০৫</td>
                  <td class="p-4">৳ ২,০০০</td>
                  <td class="p-4 text-green-700">৳ ০</td>
                  <td class="p-4 text-red-700">৳ ২,০০০</td>
                  <td class="p-3">
                    <button
                      class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
                      type="button"
                    >
                      জমা লিখুন
                    </button>
                  </td>
                </tr>
                <tr class="border-t border-slate-100">
                  <td class="p-4">আব্দুল করিম</td>
                  <td class="p-4">ওয়াশিং মেশিন · #১,০০৪</td>
                  <td class="p-4">৳ ১,২০০</td>
                  <td class="p-4 text-green-700">৳ ০</td>
                  <td class="p-4 text-red-700">৳ ১,২০০</td>
                  <td class="p-3">
                    <button
                      class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
                      type="button"
                    >
                      জমা লিখুন
                    </button>
                  </td>
                </tr>
                <tr class="border-t border-slate-100">
                  <td class="p-4">সুমাইয়া রহমান</td>
                  <td class="p-4">এসি · #১,০০৩</td>
                  <td class="p-4">৳ ১,৫০০</td>
                  <td class="p-4 text-green-700">৳ ১,৫০০</td>
                  <td class="p-4 text-red-700">৳ ০</td>
                  <td class="p-3">
                    <span
                      class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs whitespace-nowrap bg-green-50 text-green-700"
                      ><span class="h-1.5 w-1.5 rounded-full bg-current"></span>কাজ শেষ</span
                    >
                  </td>
                </tr>
                <tr class="border-t border-slate-100">
                  <td class="p-4">মোস্তাফিজুর রহমান</td>
                  <td class="p-4">ফ্রিজ · #১,০০২</td>
                  <td class="p-4">৳ ১,৮০০</td>
                  <td class="p-4 text-green-700">৳ ১,০০০</td>
                  <td class="p-4 text-red-700">৳ ৮০০</td>
                  <td class="p-3">
                    <button
                      class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
                      type="button"
                    >
                      জমা লিখুন
                    </button>
                  </td>
                </tr>
                <tr class="border-t border-slate-100">
                  <td class="p-4">ফারহানা ইয়াসমিন</td>
                  <td class="p-4">এসি · #১,০০১</td>
                  <td class="p-4">৳ ১,০০০</td>
                  <td class="p-4 text-green-700">৳ ০</td>
                  <td class="p-4 text-red-700">৳ ১,০০০</td>
                  <td class="p-3">
                    <button
                      class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
                      type="button"
                    >
                      জমা লিখুন
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <h3 class="mb-4 mt-7 text-lg font-semibold">টাকা জমার ইতিহাস</h3>
          <div class="rounded-xl border border-slate-200 bg-white">
            <div class="flex flex-wrap justify-between gap-3 border-b border-slate-100 p-5 text-sm">
              <div>
                <p class="font-medium">মোস্তাফিজুর রহমান · ফ্রিজ সার্ভিস</p>
                <p class="mt-1 text-slate-500">১৬/১২/২০২৬, ৪:০৫:০৪ PM</p>
              </div>
              <strong class="text-green-700">৳ ১,০০০</strong>
            </div>
            <div class="flex flex-wrap justify-between gap-3 border-b border-slate-100 p-5 text-sm">
              <div>
                <p class="font-medium">সুমাইয়া রহমান · এসি সার্ভিস</p>
                <p class="mt-1 text-slate-500">১৬/১২/২০২৬, ৪:০৫:০৪ PM</p>
              </div>
              <strong class="text-green-700">৳ ১,৫০০</strong>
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