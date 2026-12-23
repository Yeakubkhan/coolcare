<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Status;
use App\Models\User;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = Customer::query()
            ->with(['technician', 'statusname'])
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($innerQuery) use ($search): void {
                    $innerQuery->where('c_name', 'like', "%{$search}%")
                        ->orWhere('c_phone', 'like', "%{$search}%")
                        ->orWhere('c_address', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->integer('status')))
            ->when($request->filled('technician'), fn ($query) => $query->where('assigned_tec', $request->integer('technician')))
            ->latest('c_id')
            ->paginate(15)
            ->withQueryString();

        return view('customers.index', [
            'customers' => $customers,
            'statuses' => Status::query()->orderBy('s_id')->get(),
            'technicians' => User::query()->technicians()->orderBy('name')->get(),
            'showMoney' => $request->user()->isAdminOrSuperAdmin(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('customers.create', [
            'statuses' => Status::query()->orderBy('s_id')->get(),
            'technicians' => User::query()->technicians()->orderBy('name')->get(),
            'showMoney' => $request->user()->isAdminOrSuperAdmin(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedCustomerData($request);

        if (empty($data['status'])) {
            $data['status'] = ! empty($data['assigned_tec']) ? Status::ASSIGNED : Status::PENDING;
        }

        Customer::query()->create($data);

        return redirect()->route('customers.index')->with('success', 'কাস্টমার সফলভাবে যুক্ত হয়েছে!');
    }

    public function edit(Request $request, Customer $customer): View
    {
        return view('customers.edit', [
            'customer' => $customer,
            'statuses' => Status::query()->orderBy('s_id')->get(),
            'technicians' => User::query()->technicians()->orderBy('name')->get(),
            'showMoney' => $request->user()->isAdminOrSuperAdmin(),
        ]);
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $customer->update($this->validatedCustomerData($request, $customer));

        return redirect()->route('customers.index')->with('success', 'কাস্টমারের তথ্য আপডেট হয়েছে!');
    }

    /**
     * Assign (or re-assign) a technician. Staff may assign but the
     * price is only accepted from Admin / Super Admin.
     */
    public function assign(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'assigned_tec' => ['required', $this->technicianRule()],
            'price' => ['nullable', 'integer', 'min:0'],
        ]);

        $data = [
            'assigned_tec' => (int) $validated['assigned_tec'],
            'status' => $customer->status === Status::PENDING ? Status::ASSIGNED : $customer->status,
        ];

        if ($request->user()->isAdminOrSuperAdmin() && array_key_exists('price', $validated)) {
            $data['price'] = $validated['price'];
        }

        $customer->update($data);

        return back()->with('success', 'টেকনিশিয়ান অ্যাসাইন করা হয়েছে!');
    }

    public function updateStatus(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::exists('statuses', 's_id')],
        ]);

        $customer->update(['status' => (int) $validated['status']]);

        return back()->with('success', 'স্ট্যাটাস আপডেট হয়েছে!');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return back()->with('success', 'কাস্টমার ডিলিট করা হয়েছে।');
    }

    /**
     * Validate customer input. Money fields are only taken from
     * Admin / Super Admin; anything Staff submits for price or
     * paid_amount is silently ignored.
     *
     * @return array<string, mixed>
     */
    private function validatedCustomerData(Request $request, ?Customer $customer = null): array
    {
        $validated = $request->validate([
            'c_name' => ['required', 'string', 'min:3', 'max:100'],
            'c_phone' => [
                'required',
                'regex:/^01[3-9]\d{8}$/',
                Rule::unique('customers', 'c_phone')->ignore($customer?->c_id, 'c_id'),
            ],
            'c_address' => ['required', 'string', 'max:500'],
            'c_problem' => ['required', 'string', 'max:1000'],
            'assigned_tec' => ['nullable', $this->technicianRule()],
            'status' => ['nullable', Rule::exists('statuses', 's_id')],
            'price' => ['nullable', 'integer', 'min:0'],
            'paid_amount' => ['nullable', 'integer', 'min:0'],
        ], [
            'c_name.required' => 'কাস্টমারের নাম দিতে হবে।',
            'c_name.min' => 'নাম কমপক্ষে ৩ অক্ষরের হতে হবে।',
            'c_phone.required' => 'মোবাইল নম্বর দিতে হবে।',
            'c_phone.regex' => 'সঠিক বাংলাদেশি মোবাইল নম্বর দিন।',
            'c_phone.unique' => 'এই মোবাইল নম্বর দিয়ে আগে থেকেই কাস্টমার রয়েছে।',
            'c_address.required' => 'ঠিকানা দিতে হবে।',
            'c_problem.required' => 'সমস্যা দিতে হবে।',
        ]);

        $data = [
            'c_name' => $validated['c_name'],
            'c_phone' => $validated['c_phone'],
            'c_address' => $validated['c_address'],
            'c_problem' => $validated['c_problem'],
            'assigned_tec' => $validated['assigned_tec'] ?? null,
            'status' => isset($validated['status']) ? (int) $validated['status'] : null,
        ];

        if ($request->user()->isAdminOrSuperAdmin()) {
            $data['price'] = $validated['price'] ?? null;
            $data['paid_amount'] = $validated['paid_amount'] ?? ($customer->paid_amount ?? 0);
        }

        return $data;
    }

    private function technicianRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if ($value === null || $value === '') {
                return;
            }

            $technician = User::query()->find($value);

            if ($technician === null || ! $technician->isTechnician()) {
                $fail('সঠিক টেকনিশিয়ান নির্বাচন করুন।');
            }
        };
    }
}
