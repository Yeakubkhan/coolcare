<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class JobsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $jobs = Customer::query()
            ->with(['technician', 'statusname'])
            ->assigned()
            ->when($user->isTechnician(), fn ($query) => $query->where('assigned_tec', $user->id))
            ->when(
                $user->isAdminOrSuperAdmin() && $request->filled('technician'),
                fn ($query) => $query->where('assigned_tec', $request->integer('technician'))
            )
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->integer('status')))
            ->latest('c_id')
            ->paginate(15)
            ->withQueryString();

        return view('jobs.index', [
            'jobs' => $jobs,
            'statuses' => Status::query()->orderBy('s_id')->get(),
            'technicians' => $user->isAdminOrSuperAdmin()
                ? User::query()->technicians()->orderBy('name')->get()
                : collect(),
            'isTechnician' => $user->isTechnician(),
        ]);
    }

    public function updateStatus(Request $request, Customer $customer): RedirectResponse
    {
        $this->authorizeJobAccess($request, $customer);

        $validated = $request->validate([
            'status' => ['required', Rule::exists('statuses', 's_id')],
        ]);

        $customer->update(['status' => (int) $validated['status']]);

        return back()->with('success', 'কাজের স্ট্যাটাস আপডেট হয়েছে!');
    }

    /**
     * Record money the customer paid. Technicians can only add
     * payments to their own jobs.
     */
    public function addPayment(Request $request, Customer $customer): RedirectResponse
    {
        $this->authorizeJobAccess($request, $customer);

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
        ], [
            'amount.required' => 'কত টাকা পেয়েছেন তা লিখুন।',
            'amount.min' => 'টাকার পরিমাণ ০-এর বেশি হতে হবে।',
        ]);

        $amount = (int) $validated['amount'];

        if ($customer->price !== null && $customer->paid_amount + $amount > $customer->price) {
            throw ValidationException::withMessages([
                'amount' => 'বিলের চেয়ে বেশি টাকা নেওয়া যাবে না। বকেয়া আছে ৳'.number_format($customer->due_amount),
            ]);
        }

        $customer->increment('paid_amount', $amount);

        return back()->with('success', 'টাকা জমা হয়েছে! মোট জমা ৳'.number_format($customer->fresh()->paid_amount));
    }

    private function authorizeJobAccess(Request $request, Customer $customer): void
    {
        $user = $request->user();

        if ($user->isTechnician() && (int) $customer->assigned_tec !== $user->id) {
            abort(403, 'এটি আপনার কাজ নয়।');
        }
    }
}
