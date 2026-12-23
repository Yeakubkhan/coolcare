<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'c_name' => fake()->name(),
            'c_phone' => '01'.fake()->randomElement(['3', '4', '5', '6', '7', '8', '9']).fake()->numerify('########'),
            'c_address' => fake()->address(),
            'c_problem' => fake()->sentence(),
            'assigned_tec' => null,
            'price' => null,
            'paid_amount' => 0,
            'status' => Status::PENDING,
        ];
    }
}
