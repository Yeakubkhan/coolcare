<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Finished work (completed / cancelled). Admin / Super Admin only.
 */
class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $jobs = Customer::query()
            ->with(['technician', 'statusname'])
            ->whereIn('status', [Status::COMPLETED, Status::CANCELLED])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->integer('status')))
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('history.index', [
            'jobs' => $jobs,
            'completedCount' => Customer::query()->where('status', Status::COMPLETED)->count(),
            'cancelledCount' => Customer::query()->where('status', Status::CANCELLED)->count(),
        ]);
    }
}
