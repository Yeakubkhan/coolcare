<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Status;
use App\Models\User;
use Illuminate\View\View;

/**
 * Money summary. Admin / Super Admin only (route middleware);
 * Staff and Technician never reach this page.
 */
class AccountController extends Controller
{
    public function index(): View
    {
        $billed = (int) Customer::query()->sum('price');
        $collected = (int) Customer::query()->sum('paid_amount');

        $technicianRows = User::query()
            ->technicians()
            ->withCount([
                'assignedJobs as jobs_count',
                'assignedJobs as completed_count' => fn ($query) => $query->where('status', Status::COMPLETED),
            ])
            ->withSum('assignedJobs as billed_total', 'price')
            ->withSum('assignedJobs as collected_total', 'paid_amount')
            ->orderBy('name')
            ->get();

        $dueCustomers = Customer::query()
            ->with(['technician', 'statusname'])
            ->whereNotNull('price')
            ->whereColumn('paid_amount', '<', 'price')
            ->latest('c_id')
            ->paginate(15);

        return view('account.index', [
            'billed' => $billed,
            'collected' => $collected,
            'due' => max(0, $billed - $collected),
            'todayCollected' => (int) Customer::query()->whereDate('updated_at', today())->sum('paid_amount'),
            'technicianRows' => $technicianRows,
            'dueCustomers' => $dueCustomers,
        ]);
    }
}
