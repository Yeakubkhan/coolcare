@extends('welcome')

@section('content')
<main class="mx-auto max-w-[1600px] p-5 md:p-7 lg:p-8">
          <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div>
              <div class="mb-2 text-xs text-slate-500">হোম <span class="mx-2">/</span> মিস্ত্রি</div>
              <h2 class="text-2xl font-bold md:text-[28px]">মিস্ত্রিদের তালিকা</h2>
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
          <div class="mb-5 flex justify-end">
            <button
              class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 bg-[#1976D2] text-white hover:bg-blue-700"
              type="button"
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
                <path d="M12 5v14M5 12h14"></path></svg
              ><a href="{{ route('register') }}">নতুন মিস্ত্রি যোগ করুন</a>
            </button>
          </div>
          <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($technicians as $technician)
              <section class="rounded-xl border border-slate-200 bg-white p-6">
              <div class="mb-4 flex items-center gap-3">
                <span class="rounded-xl bg-blue-50 p-3 text-blue-600"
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
                    <path d="M14 4a6 6 0 0 0-7 8L3 17a3 3 0 0 0 4 4l5-5a6 6 0 0 0 8-7l-4 4-5-5Z"></path></svg
                ></span>
                <div class="mt-3 pb-4">
                  <h3 class="font-semibold">{{$technician->name}}</h3>
                  <a class="block text-sm text-slate-600" href="#">{{ $technician->email}}</a>
                </div>
              </div>
              <p class="mb-4 text-sm">আজকের কাজ: ২টি · নতুন কাজ নিতে পারবেন</p>
              <div class="flex flex-wrap gap-2">
                <form action="{{ route('jobs') }}" method="GET">  
                  <input type="hidden" value="{{ $technician->id }}" name="tech_id">
                  <button
                  class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 bg-[#1976D2] text-white hover:bg-blue-700"
                  type="submit">
                  বিস্তারিত দেখুন</button>
                </form>
                <button
                  class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
                  type="button"
                >
                  কাজ দিন
                </button>
              </div>
            </section>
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