@extends('welcome')

@section('content')
<main class="mx-auto max-w-[1600px] p-5 md:p-7 lg:p-8">
          <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div>
              <div class="mb-2 text-xs text-slate-500">হোম <span class="mx-2">/</span> আগের কাজ</div>
              <h2 class="text-2xl font-bold md:text-[28px]">আগের কাজের ইতিহাস</h2>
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
          <section class="overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="p-5">
              <h3 class="font-semibold">শেষ হওয়া সব কাজ</h3>
              <p class="mt-2 text-sm text-slate-600">বিস্তারিত, মেরামতের নোট ও জমা টাকা দেখতে কাজটি খুলুন।</p>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-[#F8FAFC] text-slate-600">
                  <tr>
                    <th class="px-5 py-4 font-medium">কাস্টমারের নাম</th>
                    <th class="px-5 py-4 font-medium">মোবাইল নম্বর</th>
                    <th class="px-5 py-4 font-medium">কাজের ধরন</th>
                    <th class="px-5 py-4 font-medium">মিস্ত্রির নাম</th>
                    <th class="px-5 py-4 font-medium">কাজের অবস্থা</th>
                    <th class="px-5 py-4 font-medium"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr class="border-t border-slate-100 hover:bg-blue-50/40">
                    <td class="px-5 py-4">
                      <button class="min-h-11 text-left font-medium focus-visible:ring-2 focus-visible:ring-blue-600">
                        সুমাইয়া রহমান<span class="mt-1 block text-xs font-normal text-slate-500">বুকিং #১,০০৩</span>
                      </button>
                    </td>
                    <td class="px-5 py-4 text-slate-600">০১৬৪৫-৬৭৮৯০১</td>
                    <td class="px-5 py-4">এসি সার্ভিস</td>
                    <td class="px-5 py-4 text-slate-600">মোঃ সোহেল রানা</td>
                    <td class="px-5 py-4">
                      <span
                        class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs whitespace-nowrap bg-green-50 text-green-700"
                        ><span class="h-1.5 w-1.5 rounded-full bg-current"></span>কাজ শেষ</span
                      >
                    </td>
                    <td class="pr-3">
                      <button
                        aria-label="সুমাইয়া রহমান এর কাজ দেখুন"
                        class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60"
                      >
                        <svg
                          aria-hidden="true"
                          class="h-5 w-5 shrink-0"
                          fill="none"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.7"
                          viewBox="0 0 24 24"
                        >
                          <path d="M5 12h14m-5-5 5 5-5 5"></path>
                        </svg>
                      </button>
                    </td>
                  </tr>
                  <tr class="border-t border-slate-100 hover:bg-blue-50/40">
                    <td class="px-5 py-4">
                      <button class="min-h-11 text-left font-medium focus-visible:ring-2 focus-visible:ring-blue-600">
                        মোস্তাফিজুর রহমান<span class="mt-1 block text-xs font-normal text-slate-500">বুকিং #১,০০২</span>
                      </button>
                    </td>
                    <td class="px-5 py-4 text-slate-600">০১৭৫৬-৭৮৯০১২</td>
                    <td class="px-5 py-4">ফ্রিজ সার্ভিস</td>
                    <td class="px-5 py-4 text-slate-600">মোঃ কামাল হোসেন</td>
                    <td class="px-5 py-4">
                      <span
                        class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs whitespace-nowrap bg-green-50 text-green-700"
                        ><span class="h-1.5 w-1.5 rounded-full bg-current"></span>কাজ শেষ</span
                      >
                    </td>
                    <td class="pr-3">
                      <button
                        aria-label="মোস্তাফিজুর রহমান এর কাজ দেখুন"
                        class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60"
                      >
                        <svg
                          aria-hidden="true"
                          class="h-5 w-5 shrink-0"
                          fill="none"
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.7"
                          viewBox="0 0 24 24"
                        >
                          <path d="M5 12h14m-5-5 5 5-5 5"></path>
                        </svg>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>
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