<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Role;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed roles, statuses, one demo user per role and sample customers.
     * Idempotent: safe to run again with `php artisan db:seed`.
     */
    public function run(): void
    {
        foreach (Role::NAMES as $roleId => $roleName) {
            Role::query()->updateOrCreate(
                ['role_id' => $roleId],
                ['role_name' => $roleName]
            );
        }

        foreach (Status::NAMES as $statusId => $statusName) {
            Status::query()->updateOrCreate(
                ['s_id' => $statusId],
                ['s_name' => $statusName]
            );
        }

        $demoUsers = [
            ['name' => 'Super Admin', 'email' => 'superadmin@coolcare.test', 'u_role' => Role::SUPER_ADMIN],
            ['name' => 'Admin', 'email' => 'admin@coolcare.test', 'u_role' => Role::ADMIN],
            ['name' => 'Staff', 'email' => 'staff@coolcare.test', 'u_role' => Role::STAFF],
            ['name' => 'Technician', 'email' => 'technician@coolcare.test', 'u_role' => Role::TECHNICIAN],
        ];

        $users = [];

        foreach ($demoUsers as $demoUser) {
            $users[$demoUser['u_role']] = User::withTrashed()->updateOrCreate(
                ['email' => $demoUser['email']],
                [
                    'name' => $demoUser['name'],
                    'u_role' => $demoUser['u_role'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'deleted_at' => null,
                ]
            );
        }

        $technician = $users[Role::TECHNICIAN];

        $sampleCustomers = [
            [
                'c_phone' => '01710000001',
                'c_name' => 'Rahim Uddin',
                'c_address' => 'House 12, Road 5, Dhanmondi, Dhaka',
                'c_problem' => 'AC cooling hocche na, gas check korte hobe',
                'assigned_tec' => null,
                'price' => null,
                'paid_amount' => 0,
                'status' => Status::PENDING,
            ],
            [
                'c_phone' => '01710000002',
                'c_name' => 'Fatema Begum',
                'c_address' => 'Flat 7B, Uttara Sector 11, Dhaka',
                'c_problem' => 'AC theke pani porteche',
                'assigned_tec' => $technician->id,
                'price' => 3500,
                'paid_amount' => 1000,
                'status' => Status::RUNNING,
            ],
            [
                'c_phone' => '01710000003',
                'c_name' => 'Karim Sheikh',
                'c_address' => 'Shop 4, Mirpur 10, Dhaka',
                'c_problem' => 'AC general servicing',
                'assigned_tec' => $technician->id,
                'price' => 2500,
                'paid_amount' => 2500,
                'status' => Status::COMPLETED,
            ],
            [
                'c_phone' => '01710000004',
                'c_name' => 'Nasrin Akter',
                'c_address' => 'House 3, Banani, Dhaka',
                'c_problem' => 'Remote kaj korche na',
                'assigned_tec' => $technician->id,
                'price' => 1500,
                'paid_amount' => 0,
                'status' => Status::ASSIGNED,
            ],
        ];

        foreach ($sampleCustomers as $sampleCustomer) {
            Customer::withTrashed()->updateOrCreate(
                ['c_phone' => $sampleCustomer['c_phone']],
                array_merge($sampleCustomer, ['deleted_at' => null])
            );
        }
    }
}
