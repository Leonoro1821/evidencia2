<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Status;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition()
    {
        $user = User::inRandomOrder()->first();
        $status = Status::inRandomOrder()->first();

        return [
            'invoice_number' => strtoupper($this->faker->bothify('INV###??')),
            'user_id' => $user ? $user->id : null,
            'client_name' => $this->faker->company(),
            'description' => $this->faker->sentence(),
            'status_id' => $status ? $status->id : null,
        ];
    }
}