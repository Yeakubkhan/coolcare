@extends('welcome')

@section('content')
<main class="mx-auto max-w-[1600px] p-5 md:p-7 lg:p-8">
          <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div>
              <div class="mb-2 text-xs text-slate-500">হোম <span class="mx-2">/</span> কাজের তালিকা</div>
              <h2 class="text-2xl font-bold md:text-[28px]">কাজের তালিকা</h2>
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
          <div class="mb-5 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            <input
              aria-label="কাজ খুঁজুন"
              class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
              placeholder="কাস্টমারের নাম বা ফোন"
              value=""
            /><select
              aria-label="কাজের অবস্থা"
              class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
            >
              <option selected="" value="">সব অবস্থা</option>
              <option>নতুন</option>
              <option>মিস্ত্রি পাঠানো হয়েছে</option>
              <option>কাজ চলছে</option>
              <option>কাজ শেষ</option>
              <option>বাতিল</option></select
            ><input
              aria-label="কাজের তারিখ"
              class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
              type="date"
              value=""
            /><select
              aria-label="মিস্ত্রি বেছে নিন"
              class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
            >
              <option selected="" value="">সব মিস্ত্রি</option>
              <option value="1">মোঃ সোহেল রানা</option>
              <option value="2">মোঃ কামাল হোসেন</option>
              <option value="3">মোঃ জাহিদ হাসান</option>
            </select>
          </div>
          <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($customers as $customer)
              <button
              class="rounded-xl border border-slate-200 bg-white p-5 text-left hover:border-blue-400 focus-visible:ring-2 focus-visible:ring-blue-600"
            >
              <div class="mb-4 flex items-center justify-between gap-2">
                <span class="text-xs text-slate-500">বুকিং #১,০০৬</span
                ><span
                  class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs whitespace-nowrap bg-blue-50 text-blue-700"
                  ><span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{$customer->statusname->s_name}}</span
                >
              </div>
              <h3 class="font-semibold">{{$customer->c_name}}</h3>
              <p class="mt-2 text-sm text-slate-600">{{$customer->c_phone}}</p>
              <p class="mt-2 text-sm text-slate-600">{{$customer->c_address}}</p>
              <div class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-sm">
                <p>{{$customer->c_problem}}</p>
                <p class="text-slate-600">{{$customer->technician->name}}</p>
                <div class="flex justify-between">
                  <span>১৬ ডিসেম্বর, ২০২৬</span><strong class="text-blue-700">৳ {{$customer->price}}</strong>
                </div>
              </div></button>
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

@endsection