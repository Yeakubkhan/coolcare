@extends('welcome')

@section('content')
<main class="mx-auto max-w-[1600px] p-5 md:p-7 lg:p-8">
          <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div>
              <div class="mb-2 text-xs text-slate-500">হোম <span class="mx-2">/</span> নতুন বুকিং</div>
              <h2 class="text-2xl font-bold md:text-[28px]">নতুন সার্ভিস বুকিং</h2>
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
          <form id="customerForm" action="" method="post"
          class="max-w-4xl rounded-xl border border-slate-200 bg-white p-6 md:p-8">
          @csrf
          {{-- @method="PATCH" --}}
            <h3 class="mb-6 border-b border-slate-100 pb-5 text-lg font-semibold">বুকিংয়ের তথ্য দিন</h3>
            <div class="grid gap-5 md:grid-cols-2">
              <label class="flex flex-col gap-2 text-sm font-medium text-slate-700"
                >কাস্টমারের নাম<select
                  id="customer-select"
                  class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                  name="customer"
                  required=""
                >
                <option selected="" value="">কাস্টমার বেছে নিন</option>
                @foreach ($customers as $customer)
                  <option value="{{ $customer->c_id }}"
                    data-phone="{{ $customer->c_phone }}" 
                    data-address="{{ $customer->c_address }}"
                    data-problem="{{ $customer->c_problem }}">
                {{ $customer->c_name }}
                  </option>
                @endforeach
                 
                </select></label
              >
              <div class="flex items-end">
                <button
                  class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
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
                  >নতুন কাস্টমার যোগ করুন
                </button>
              </div>
              <label class="flex flex-col gap-2 text-sm font-medium text-slate-700"
                >মোবাইল নম্বর<input
                  id="customer-phone"
                  class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 bg-slate-50"
                  placeholder="কাস্টমার বাছাই করলে দেখা যাবে"
                  readonly=""
                  value="" /></label
              ><label class="flex flex-col gap-2 text-sm font-medium text-slate-700"
                >বাসার ঠিকানা<input
                  id="customer-address"
                  class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 bg-slate-50"
                  placeholder="কাস্টমার বাছাই করলে দেখা যাবে"
                  readonly=""
                  value="" /></label>
                <label class="flex flex-col gap-2 text-sm font-medium text-slate-700">
                  সার্ভিসের তারিখ<input
                  class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                  name="date"
                  required=""
                  type="date"
                  value="2026-12-16"
              /></label>
              <div class="md:col-span-2">
                <label class="flex flex-col gap-2 text-sm font-medium text-slate-700"
                  >কী সমস্যা হয়েছে?<input 
                    id="customer-problem"
                    type="text"
                    class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                    name="problem"
                    placeholder="যেমন: এসি ঠান্ডা হচ্ছে না"
                    readonly=""
                  >
                </label>
              </div>
              <label class="flex flex-col gap-2 text-sm font-medium text-slate-700"
                >সার্ভিস চার্জ (টাকা)<input
                  class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                  min="1"
                  name="price"
                  placeholder="যেমন: ১৫০০"
                  required=""
                  type="number" /></label
              ><label class="flex flex-col gap-2 text-sm font-medium text-slate-700"
                >কোন মিস্ত্রি যাবেন?<select
                  class="w-full min-h-12 rounded-lg border border-slate-200 bg-white px-3 py-2 text-base outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                  name="tech"
                  required=""
                >
                <option value="">মিস্ত্রি বেছে নিন</option>
                @foreach ($technicians as $technician)
                  <option value="{{ $technician->id }}">{{$technician->name}}</option>
                @endforeach
                </select></label
              >
            </div>
            <div class="mt-7 flex gap-3 border-t border-slate-100 pt-6">
              <button
                class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 bg-[#1976D2] text-white hover:bg-blue-700"
                type="submit"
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
                  <path d="m5 12 4 4L19 6"></path></svg
                >বুকিং নিশ্চিত করুন</button
              ><a
                class="min-h-11 rounded-lg px-4 py-2.5 text-sm font-medium inline-flex items-center justify-center gap-2 transition-colors focus-visible:ring-2 focus-visible:ring-blue-600 cursor-pointer disabled:opacity-60 border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
                href="index.html"
                onclick="
                  history.back();
                  return false;
                "
                >ফিরে যান</a
              >
            </div>
          </form>
          <footer
            class="mt-8 flex flex-wrap justify-between gap-2 border-t border-slate-200/80 pt-5 text-xs text-slate-500"
          >
            <span>© ২,০২৬ কুল কেয়ার। সব কাজের সহজ হিসাব।</span
            ><span class="flex items-center gap-1.5"
              ><span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>তথ্য এই ব্রাউজারে রাখা হচ্ছে</span
            >
          </footer>
        </main>
<!--Customer phone & address Auto fell-->
<script>
    document.getElementById('customer-select').addEventListener('change', function() {
        // সিলেক্ট করা অপশনটি ধরা
        let customerId = this.value;
        let selectedOption = this.options[this.selectedIndex];

        // data অ্যাট্রিবিউট থেকে ভ্যালু নেওয়া (কিছু না থাকলে খালি স্ট্রিং হবে)
        let phone = selectedOption.getAttribute('data-phone') || '';
        let address = selectedOption.getAttribute('data-address') || '';
        let problem = selectedOption.getAttribute('data-problem') || '';
        let form = document.getElementById('customerForm');

        // ইনপুট ফিল্ডগুলোতে ভ্যালু বসানো
        document.getElementById('customer-phone').value = phone;
        document.getElementById('customer-address').value = address;
        document.getElementById('customer-problem').value = problem;

        if (customerId) {
            // আপনার রাউট অনুযায়ী action সেট করুন
            form.action = "/customer/update/" + customerId;
        } else {
            form.action = "";
        }
    });
</script>
@endsection('content')