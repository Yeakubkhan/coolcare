<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', [
            'users' => User::query()->with('role')->orderBy('u_role')->orderBy('name')->paginate(20),
        ]);
    }

    public function create(Request $request): View
    {
        return view('users.create', [
            'roles' => $this->assignableRoles($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')],
            'u_role' => ['required', Rule::in($this->assignableRoles($request)->pluck('role_id')->all())],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'u_role' => (int) $validated['u_role'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        return redirect()->route('users.index')->with('success', 'নতুন ইউজার তৈরি হয়েছে!');
    }

    public function edit(Request $request, User $user): View
    {
        $this->authorizeManage($request, $user);

        return view('users.edit', [
            'user' => $user,
            'roles' => $this->assignableRoles($request),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorizeManage($request, $user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'u_role' => ['required', Rule::in($this->assignableRoles($request)->pluck('role_id')->all())],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        if ($user->isSuperAdmin()
            && (int) $validated['u_role'] !== Role::SUPER_ADMIN
            && $this->superAdminCount() <= 1) {
            return back()->withErrors(['u_role' => 'শেষ Super Admin-এর রোল পরিবর্তন করা যাবে না।'])->withInput();
        }

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'u_role' => (int) $validated['u_role'],
        ]);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'ইউজারের তথ্য আপডেট হয়েছে!');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->authorizeManage($request, $user);

        if ($request->user()->id === $user->id) {
            return back()->withErrors(['user' => 'নিজেকে ডিলিট করা যাবে না।']);
        }

        if ($user->isSuperAdmin() && $this->superAdminCount() <= 1) {
            return back()->withErrors(['user' => 'শেষ Super Admin-কে ডিলিট করা যাবে না।']);
        }

        $user->delete();

        return back()->with('success', 'ইউজার ডিলিট করা হয়েছে।');
    }

    /**
     * Admin manages Admin/Staff/Technician only; Super Admin manages everyone.
     */
    private function authorizeManage(Request $request, User $target): void
    {
        if ($request->user()->isAdmin() && $target->isSuperAdmin()) {
            abort(403, 'Admin Super Admin অ্যাকাউন্ট পরিবর্তন করতে পারবেন না।');
        }
    }

    private function assignableRoles(Request $request)
    {
        $roles = Role::query()->orderBy('role_id');

        if ($request->user()->isAdmin()) {
            $roles->where('role_id', '!=', Role::SUPER_ADMIN);
        }

        return $roles->get();
    }

    private function superAdminCount(): int
    {
        return User::query()->withRole(Role::SUPER_ADMIN)->count();
    }
}
