<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Trash is Super Admin only (enforced by the route middleware and
 * re-checked here). Admin can delete, but can never restore.
 */
class TrashController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeSuperAdmin($request);

        return view('trash.index', [
            'customers' => Customer::onlyTrashed()->with(['technician', 'statusname'])->latest('deleted_at')->get(),
            'users' => User::onlyTrashed()->with('role')->latest('deleted_at')->get(),
        ]);
    }

    public function restoreCustomer(Request $request, int $id): RedirectResponse
    {
        $this->authorizeSuperAdmin($request);

        Customer::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'কাস্টমার restore করা হয়েছে!');
    }

    public function forceDeleteCustomer(Request $request, int $id): RedirectResponse
    {
        $this->authorizeSuperAdmin($request);

        Customer::onlyTrashed()->findOrFail($id)->forceDelete();

        return back()->with('success', 'কাস্টমার স্থায়ীভাবে ডিলিট করা হয়েছে।');
    }

    public function restoreUser(Request $request, int $id): RedirectResponse
    {
        $this->authorizeSuperAdmin($request);

        User::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'ইউজার restore করা হয়েছে!');
    }

    public function forceDeleteUser(Request $request, int $id): RedirectResponse
    {
        $this->authorizeSuperAdmin($request);

        User::onlyTrashed()->findOrFail($id)->forceDelete();

        return back()->with('success', 'ইউজার স্থায়ীভাবে ডিলিট করা হয়েছে।');
    }

    private function authorizeSuperAdmin(Request $request): void
    {
        abort_unless($request->user()->isSuperAdmin(), 403, 'শুধু Super Admin Trash ব্যবহার করতে পারবেন।');
    }
}
