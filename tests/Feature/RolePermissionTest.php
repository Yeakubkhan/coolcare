<?php

use App\Models\Customer;
use App\Models\Role;
use App\Models\Status;
use App\Models\User;

beforeEach(function (): void {
    foreach (Role::NAMES as $roleId => $roleName) {
        Role::query()->updateOrCreate(['role_id' => $roleId], ['role_name' => $roleName]);
    }

    foreach (Status::NAMES as $statusId => $statusName) {
        Status::query()->updateOrCreate(['s_id' => $statusId], ['s_name' => $statusName]);
    }
});

function makeCustomer(array $attributes = []): Customer
{
    return Customer::factory()->create(array_merge([
        'c_name' => 'Test Customer',
        'c_phone' => '01712345678',
        'price' => 9999,
        'paid_amount' => 4444,
        'status' => Status::ASSIGNED,
    ], $attributes));
}

test('staff cannot see money on the customer list or dashboard', function (): void {
    $staff = User::factory()->staff()->create();
    makeCustomer();

    $this->actingAs($staff)
        ->get(route('customers.index'))
        ->assertOk()
        ->assertSee('Test Customer')
        ->assertDontSee('9,999')
        ->assertDontSee('4,444')
        ->assertDontSee('5,555');

    $this->actingAs($staff)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertViewIs('dashboard.staff')
        ->assertDontSee('9,999')
        ->assertDontSee('4,444')
        ->assertDontSee('৳');
});

test('staff cannot reach money pages', function (): void {
    $staff = User::factory()->staff()->create();

    $this->actingAs($staff)->get(route('account'))->assertForbidden();
    $this->actingAs($staff)->get(route('history'))->assertForbidden();
    $this->actingAs($staff)->get(route('users.index'))->assertForbidden();
    $this->actingAs($staff)->get(route('trash'))->assertForbidden();
});

test('staff can add a customer, assign a technician and update status without touching money', function (): void {
    $staff = User::factory()->staff()->create();
    $technician = User::factory()->technician()->create();

    // Even if money fields are submitted, they must be ignored for Staff.
    $this->actingAs($staff)
        ->post(route('customers.store'), [
            'c_name' => 'New Customer',
            'c_phone' => '01812345678',
            'c_address' => 'Dhaka',
            'c_problem' => 'AC problem',
            'price' => 7777,
            'paid_amount' => 1111,
        ])
        ->assertRedirect(route('customers.index'));

    $customer = Customer::query()->where('c_phone', '01812345678')->firstOrFail();
    expect($customer->price)->toBeNull()
        ->and($customer->paid_amount)->toBe(0)
        ->and($customer->status)->toBe(Status::PENDING);

    $this->actingAs($staff)
        ->post(route('customers.assign', $customer), [
            'assigned_tec' => $technician->id,
            'price' => 7777,
        ])
        ->assertRedirect();

    $customer->refresh();
    expect((int) $customer->assigned_tec)->toBe($technician->id)
        ->and($customer->status)->toBe(Status::ASSIGNED)
        ->and($customer->price)->toBeNull();

    $this->actingAs($staff)
        ->post(route('customers.status', $customer), ['status' => Status::RUNNING])
        ->assertRedirect();

    expect($customer->fresh()->status)->toBe(Status::RUNNING);
});

test('staff cannot delete a customer', function (): void {
    $staff = User::factory()->staff()->create();
    $customer = makeCustomer();

    $this->actingAs($staff)
        ->delete(route('customers.destroy', $customer))
        ->assertForbidden();

    expect(Customer::query()->find($customer->c_id))->not->toBeNull();
});

test('technician sees only own jobs, even with a tech_id parameter', function (): void {
    $technician = User::factory()->technician()->create();
    $otherTechnician = User::factory()->technician()->create();

    makeCustomer(['c_name' => 'My Job Customer', 'c_phone' => '01711111111', 'assigned_tec' => $technician->id]);
    makeCustomer(['c_name' => 'Other Job Customer', 'c_phone' => '01722222222', 'assigned_tec' => $otherTechnician->id]);

    $this->actingAs($technician)
        ->get(route('jobs', ['tech_id' => $otherTechnician->id, 'technician' => $otherTechnician->id]))
        ->assertOk()
        ->assertSee('My Job Customer')
        ->assertDontSee('Other Job Customer');

    $this->actingAs($technician)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertViewIs('dashboard.technician')
        ->assertSee('My Job Customer')
        ->assertDontSee('Other Job Customer');
});

test('technician can update own job status and add payment, but not another technician job', function (): void {
    $technician = User::factory()->technician()->create();
    $otherTechnician = User::factory()->technician()->create();

    $ownJob = makeCustomer(['c_phone' => '01733333333', 'assigned_tec' => $technician->id, 'price' => 5000, 'paid_amount' => 1000]);
    $otherJob = makeCustomer(['c_phone' => '01744444444', 'assigned_tec' => $otherTechnician->id, 'price' => 5000, 'paid_amount' => 0]);

    $this->actingAs($technician)
        ->post(route('jobs.status', $ownJob), ['status' => Status::RUNNING])
        ->assertRedirect();
    expect($ownJob->fresh()->status)->toBe(Status::RUNNING);

    $this->actingAs($technician)
        ->post(route('jobs.payment', $ownJob), ['amount' => 1500])
        ->assertRedirect();
    expect($ownJob->fresh()->paid_amount)->toBe(2500)
        ->and($ownJob->fresh()->due_amount)->toBe(2500);

    // Overpayment beyond the bill is rejected.
    $this->actingAs($technician)
        ->post(route('jobs.payment', $ownJob), ['amount' => 99999])
        ->assertSessionHasErrors('amount');
    expect($ownJob->fresh()->paid_amount)->toBe(2500);

    $this->actingAs($technician)
        ->post(route('jobs.status', $otherJob), ['status' => Status::COMPLETED])
        ->assertForbidden();

    $this->actingAs($technician)
        ->post(route('jobs.payment', $otherJob), ['amount' => 500])
        ->assertForbidden();

    expect($otherJob->fresh()->paid_amount)->toBe(0);
});

test('admin can delete but cannot access trash or restore', function (): void {
    $admin = User::factory()->admin()->create();
    $customer = makeCustomer();

    $this->actingAs($admin)
        ->delete(route('customers.destroy', $customer))
        ->assertRedirect();

    expect(Customer::query()->find($customer->c_id))->toBeNull()
        ->and(Customer::onlyTrashed()->find($customer->c_id))->not->toBeNull();

    $this->actingAs($admin)->get(route('trash'))->assertForbidden();

    $this->actingAs($admin)
        ->post(route('trash.customers.restore', $customer->c_id))
        ->assertForbidden();

    $this->actingAs($admin)
        ->delete(route('trash.customers.force-delete', $customer->c_id))
        ->assertForbidden();

    expect(Customer::onlyTrashed()->find($customer->c_id))->not->toBeNull();
});

test('super admin can restore and permanently delete from trash', function (): void {
    $superAdmin = User::factory()->superAdmin()->create();
    $customer = makeCustomer();
    $customer->delete();

    $this->actingAs($superAdmin)
        ->get(route('trash'))
        ->assertOk()
        ->assertSee('Test Customer');

    $this->actingAs($superAdmin)
        ->post(route('trash.customers.restore', $customer->c_id))
        ->assertRedirect();

    expect(Customer::query()->find($customer->c_id))->not->toBeNull();

    $customer->fresh()->delete();

    $this->actingAs($superAdmin)
        ->delete(route('trash.customers.force-delete', $customer->c_id))
        ->assertRedirect();

    expect(Customer::withTrashed()->find($customer->c_id))->toBeNull();
});

test('each role gets its own dashboard', function (): void {
    makeCustomer();

    $this->actingAs(User::factory()->superAdmin()->create())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertViewIs('dashboard.super-admin');

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertViewIs('dashboard.admin');

    $this->actingAs(User::factory()->staff()->create())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertViewIs('dashboard.staff');

    $this->actingAs(User::factory()->technician()->create())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertViewIs('dashboard.technician');
});

test('admin manages users but cannot touch super admin accounts', function (): void {
    $admin = User::factory()->admin()->create();
    $superAdmin = User::factory()->superAdmin()->create();

    $this->actingAs($admin)
        ->post(route('users.store'), [
            'name' => 'New Staff',
            'email' => 'newstaff@coolcare.test',
            'u_role' => Role::STAFF,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('users.index'));

    expect(User::query()->where('email', 'newstaff@coolcare.test')->exists())->toBeTrue();

    // Admin cannot create a Super Admin.
    $this->actingAs($admin)
        ->post(route('users.store'), [
            'name' => 'Sneaky',
            'email' => 'sneaky@coolcare.test',
            'u_role' => Role::SUPER_ADMIN,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertSessionHasErrors('u_role');

    $this->actingAs($admin)->get(route('users.edit', $superAdmin))->assertForbidden();
    $this->actingAs($admin)->delete(route('users.destroy', $superAdmin))->assertForbidden();

    // Nobody can delete themselves.
    $this->actingAs($admin)
        ->delete(route('users.destroy', $admin))
        ->assertSessionHasErrors('user');
});

test('booking page lists unassigned customers and old boking url redirects', function (): void {
    $staff = User::factory()->staff()->create();
    makeCustomer(['c_name' => 'Waiting Customer', 'c_phone' => '01755555555', 'assigned_tec' => null, 'status' => Status::PENDING]);

    $this->actingAs($staff)
        ->get(route('booking'))
        ->assertOk()
        ->assertSee('Waiting Customer')
        ->assertDontSee('9,999');

    $this->actingAs($staff)->get('/boking')->assertRedirect('/booking');
});

test('all main pages render for the roles allowed to see them', function (): void {
    $superAdmin = User::factory()->superAdmin()->create();
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();
    $technician = User::factory()->technician()->create();
    $customer = makeCustomer(['assigned_tec' => $technician->id]);

    foreach (['dashboard', 'customers.index', 'customers.create', 'booking', 'jobs', 'technicians', 'account', 'history', 'users.index', 'users.create', 'settings', 'profile', 'profile.edit'] as $routeName) {
        $this->actingAs($admin)->get(route($routeName))->assertOk();
        $this->actingAs($superAdmin)->get(route($routeName))->assertOk();
    }

    $this->actingAs($superAdmin)->get(route('trash'))->assertOk();
    $this->actingAs($admin)->get(route('customers.edit', $customer))->assertOk();
    $this->actingAs($admin)->get(route('users.edit', $staff))->assertOk();

    foreach (['dashboard', 'customers.index', 'customers.create', 'booking', 'technicians', 'settings', 'profile'] as $routeName) {
        $this->actingAs($staff)->get(route($routeName))->assertOk();
    }
    $this->actingAs($staff)->get(route('customers.edit', $customer))->assertOk();

    foreach (['dashboard', 'jobs', 'settings', 'profile', 'profile.edit'] as $routeName) {
        $this->actingAs($technician)->get(route($routeName))->assertOk();
    }

    // Technician cannot reach customer management or money pages.
    $this->actingAs($technician)->get(route('customers.index'))->assertForbidden();
    $this->actingAs($technician)->get(route('booking'))->assertForbidden();
    $this->actingAs($technician)->get(route('account'))->assertForbidden();
});
