<?php

namespace App\Http\Controllers;

use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TechnicianController extends Controller
{
    public function index(Request $request): View
    {
        $technicians = User::query()
            ->technicians()
            ->withCount([
                'assignedJobs as jobs_count',
                'assignedJobs as running_count' => fn ($query) => $query->whereIn('status', [Status::ASSIGNED, Status::RUNNING]),
                'assignedJobs as completed_count' => fn ($query) => $query->where('status', Status::COMPLETED),
            ])
            ->when(
                $request->user()->isAdminOrSuperAdmin(),
                fn ($query) => $query->withSum('assignedJobs as collected_total', 'paid_amount')
            )
            ->orderBy('name')
            ->get();

        return view('technicians.index', [
            'technicians' => $technicians,
            'showMoney' => $request->user()->isAdminOrSuperAdmin(),
        ]);
    }
}
