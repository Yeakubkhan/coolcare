<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isTechnician()) {
            return $this->technicianDashboard($user);
        }

        if ($user->isStaff()) {
            return $this->staffDashboard();
        }

        if ($user->isAdminOrSuperAdmin()) {
            return $this->adminDashboard($user);
        }

        // Users without a role yet get the money-free staff view.
        return $this->staffDashboard();
    }

    private function adminDashboard(User $user): View
    {
        $today = Customer::query()->whereDate('created_at', today());

        $stats = [
            'today_bookings' => (clone $today)->count(),
            'pending' => Customer::query()->where('status', Status::PENDING)->count(),
            'running' => Customer::query()->whereIn('status', [Status::ASSIGNED, Status::RUNNING])->count(),
            'completed_today' => Customer::query()
                ->where('status', Status::COMPLETED)
                ->whereDate('updated_at', today())
                ->count(),
            'total_customers' => Customer::query()->count(),
            'total_technicians' => User::query()->technicians()->count(),
            'billed' => (int) Customer::query()->sum('price'),
            'collected' => (int) Customer::query()->sum('paid_amount'),
        ];
        $stats['due'] = max(0, $stats['billed'] - $stats['collected']);
        $stats['trash_count'] = $user->isSuperAdmin()
            ? Customer::onlyTrashed()->count() + User::onlyTrashed()->count()
            : null;

        $recentJobs = Customer::query()
            ->with(['technician', 'statusname'])
            ->latest('c_id')
            ->limit(8)
            ->get();

        return view($user->isSuperAdmin() ? 'dashboard.super-admin' : 'dashboard.admin', [
            'stats' => $stats,
            'recentJobs' => $recentJobs,
            'showMoney' => true,
        ]);
    }

    private function staffDashboard(): View
    {
        $stats = [
            'today_bookings' => Customer::query()->whereDate('created_at', today())->count(),
            'pending' => Customer::query()->where('status', Status::PENDING)->count(),
            'unassigned' => Customer::query()->unassigned()
                ->whereNotIn('status', [Status::COMPLETED, Status::CANCELLED])
                ->count(),
            'running' => Customer::query()->whereIn('status', [Status::ASSIGNED, Status::RUNNING])->count(),
            'completed_today' => Customer::query()
                ->where('status', Status::COMPLETED)
                ->whereDate('updated_at', today())
                ->count(),
            'total_customers' => Customer::query()->count(),
        ];

        $recentJobs = Customer::query()
            ->with(['technician', 'statusname'])
            ->latest('c_id')
            ->limit(8)
            ->get();

        return view('dashboard.staff', [
            'stats' => $stats,
            'recentJobs' => $recentJobs,
            'showMoney' => false,
        ]);
    }

    private function technicianDashboard(User $user): View
    {
        $ownJobs = Customer::query()->where('assigned_tec', $user->id);

        $stats = [
            'today_jobs' => (clone $ownJobs)->whereDate('created_at', today())->count(),
            'pending' => (clone $ownJobs)->whereIn('status', [Status::PENDING, Status::ASSIGNED])->count(),
            'running' => (clone $ownJobs)->where('status', Status::RUNNING)->count(),
            'completed' => (clone $ownJobs)->where('status', Status::COMPLETED)->count(),
            'collected' => (int) (clone $ownJobs)->sum('paid_amount'),
            'due' => max(0, (int) (clone $ownJobs)->sum('price') - (int) (clone $ownJobs)->sum('paid_amount')),
        ];

        $recentJobs = (clone $ownJobs)
            ->with(['technician', 'statusname'])
            ->latest('c_id')
            ->limit(8)
            ->get();

        return view('dashboard.technician', [
            'stats' => $stats,
            'recentJobs' => $recentJobs,
            'showMoney' => true,
        ]);
    }
}
