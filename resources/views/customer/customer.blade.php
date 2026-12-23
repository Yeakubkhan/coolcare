@extends('welcome')

@section('content')

<!-- Customer Modal -->
<div id="customerModal"
     class="hidden fixed inset-0 z-50 bg-slate-900/50
            items-end sm:items-center justify-center
            p-0 sm:p-4">

    <!-- Modal Content -->
    <div id="modalContent"
         class="bg-white w-full sm:max-w-lg
                rounded-t-2xl sm:rounded-2xl
                shadow-xl max-h-[95vh] sm:max-h-[90vh]
                overflow-y-auto">

        <!-- Header -->
        <div class="sticky top-0 bg-white z-10 flex items-center
                    justify-between border-b border-slate-200
                    px-5 py-4">

            <div>
                <h2 class="text-xl font-bold text-slate-800">
                    নতুন কাস্টমার যোগ করুন
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    কাস্টমারের তথ্য পূরণ করুন
                </p>
            </div>

            <button type="button" id="closeCustomerModal"
                    class="h-9 w-9 flex items-center justify-center
                           rounded-lg text-slate-500 hover:bg-slate-100">
                ✕
            </button>
        </div>

        <!-- Form -->
        <form id="customerForm" class="p-5 space-y-4">

            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    নাম <span class="text-red-500">*</span>
                </label>

                <input type="text" name="name" required
                       placeholder="কাস্টমারের নাম লিখুন"
                       class="w-full border border-slate-300 rounded-lg
                              bg-[#F8FAFC] px-4 py-3 outline-none
                              focus:border-blue-600 focus:ring-2
                              focus:ring-blue-100">
            </div>

            <!-- Phone -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    মোবাইল নম্বর <span class="text-red-500">*</span>
                </label>

                <input type="tel" name="phone" required
                       maxlength="11"
                       pattern="01[3-9][0-9]{8}"
                       placeholder="01XXXXXXXXX"
                       class="w-full border border-slate-300 rounded-lg
                              bg-[#F8FAFC] px-4 py-3 outline-none
                              focus:border-blue-600 focus:ring-2
                              focus:ring-blue-100">
            </div>

            <!-- Address -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    ঠিকানা <span class="text-red-500">*</span>
                </label>

                <textarea name="address" rows="2" required
                          placeholder="বাসা, রোড ও এলাকার নাম"
                          class="w-full border border-slate-300 rounded-lg
                                 bg-[#F8FAFC] px-4 py-3 outline-none resize-none
                                 focus:border-blue-600 focus:ring-2
                                 focus:ring-blue-100"></textarea>
            </div>

            <!-- Problem -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    সমস্যা <span class="text-red-500">*</span>
                </label>

                <textarea name="problem" rows="3" required
                          placeholder="যেমন: এসি ঠান্ডা হচ্ছে না"
                          class="w-full border border-slate-300 rounded-lg
                                 bg-[#F8FAFC] px-4 py-3 outline-none resize-none
                                 focus:border-blue-600 focus:ring-2
                                 focus:ring-blue-100"></textarea>
            </div>

            <!-- Footer -->
            <div class="flex flex-col-reverse sm:flex-row
                        justify-end gap-3 pt-4 border-t border-slate-200">

                <button type="button" id="cancelCustomerModal"
                        class="w-full sm:w-auto px-5 py-3 rounded-lg
                               border border-slate-300 text-slate-600
                               hover:bg-slate-100">
                    বাতিল
                </button>

                <button type="submit"
                        class="w-full sm:w-auto px-5 py-3 rounded-lg
                               bg-[#1976D2] text-white
                               hover:bg-blue-700">
                    সংরক্ষণ করুন
                </button>
            </div>

        </form>
    </div>
</div>

<script>

const modal = document.getElementById('customerModal');

const openBtn = document.getElementById('openCustomerModal');
const closeBtn = document.getElementById('closeCustomerModal');
const cancelBtn = document.getElementById('cancelCustomerModal');

const form = document.getElementById('customerForm');

// Open Modal
function openModal(e) {
    e.preventDefault();

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    document.body.style.overflow = 'hidden';
}

// Close Modal
function closeModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');

    document.body.style.overflow = '';
}

// Button Events
openBtn.addEventListener('click', openModal);
closeBtn.addEventListener('click', closeModal);
cancelBtn.addEventListener('click', closeModal);

// Outside Click
modal.addEventListener('click', function(e) {
    if (e.target === modal) {
        closeModal();
    }
});

// Escape Key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
        closeModal();
    }
});

// Demo Submit
form.addEventListener('submit', function(e) {
    e.preventDefault();

    const customer = Object.fromEntries(
        new FormData(form).entries()
    );

    console.log(customer);

    alert('কাস্টমার তথ্য গ্রহণ করা হয়েছে!');

    form.reset();
    closeModal();
});

</script>

@endsection