<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Customers still waiting for a technician.
     */
    public function index(Request $request): View
    {
        $customers = Customer::query()
            ->with(['statusname'])
            ->unassigned()
            ->whereNotIn('status', [Status::COMPLETED, Status::CANCELLED])
            ->latest('c_id')
            ->paginate(15);

        return view('booking.index', [
            'customers' => $customers,
            'technicians' => User::query()->technicians()->orderBy('name')->get(),
            'showMoney' => $request->user()->isAdminOrSuperAdmin(),
        ]);
    }
}
