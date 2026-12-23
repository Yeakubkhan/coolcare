{{-- Expects: $customer (nullable), $statuses, $technicians, $showMoney --}}
@php $customer = $customer ?? null; @endphp
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div>
        <label class="label" for="c_name">কাস্টমারের নাম *</label>
        <input id="c_name" name="c_name" class="input" value="{{ old('c_name', $customer?->c_name) }}" required>
        <x-input-error :messages="$errors->get('c_name')" class="mt-1.5" />
    </div>
    <div>
        <label class="label" for="c_phone">মোবাইল নম্বর *</label>
        <input id="c_phone" name="c_phone" class="input" value="{{ old('c_phone', $customer?->c_phone) }}" placeholder="01XXXXXXXXX" required>
        <x-input-error :messages="$errors->get('c_phone')" class="mt-1.5" />
    </div>
    <div class="sm:col-span-2">
        <label class="label" for="c_address">ঠিকানা *</label>
        <input id="c_address" name="c_address" class="input" value="{{ old('c_address', $customer?->c_address) }}" required>
        <x-input-error :messages="$errors->get('c_address')" class="mt-1.5" />
    </div>
    <div class="sm:col-span-2">
        <label class="label" for="c_problem">সমস্যা *</label>
        <textarea id="c_problem" name="c_problem" class="input" rows="3" required>{{ old('c_problem', $customer?->c_problem) }}</textarea>
        <x-input-error :messages="$errors->get('c_problem')" class="mt-1.5" />
    </div>
    <div>
        <label class="label" for="assigned_tec">টেকনিশিয়ান</label>
        <select id="assigned_tec" name="assigned_tec" class="input">
            <option value="">— অ্যাসাইন করা হয়নি —</option>
            @foreach ($technicians as $technician)
                <option value="{{ $technician->id }}" @selected((string) old('assigned_tec', $customer?->assigned_tec) === (string) $technician->id)>{{ $technician->name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('assigned_tec')" class="mt-1.5" />
    </div>
    <div>
        <label class="label" for="status">স্ট্যাটাস</label>
        <select id="status" name="status" class="input">
            <option value="">— অটো —</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->s_id }}" @selected((string) old('status', $customer?->status) === (string) $status->s_id)>{{ $status->s_name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-1.5" />
    </div>
    @if ($showMoney)
        <div>
            <label class="label" for="price">বিল (৳)</label>
            <input id="price" name="price" type="number" min="0" class="input" value="{{ old('price', $customer?->price) }}">
            <x-input-error :messages="$errors->get('price')" class="mt-1.5" />
        </div>
        <div>
            <label class="label" for="paid_amount">জমা (৳)</label>
            <input id="paid_amount" name="paid_amount" type="number" min="0" class="input" value="{{ old('paid_amount', $customer?->paid_amount ?? 0) }}">
            <x-input-error :messages="$errors->get('paid_amount')" class="mt-1.5" />
        </div>
    @endif
</div>
