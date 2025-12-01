<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Department;
use App\Models\Role;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition()
    {
        $department = Department::inRandomOrder()->first();
        $role = Role::inRandomOrder()->first();

        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'department_id' => $department ? $department->id : null,
            'role_id' => $role ? $role->id : null,
            'active' => true,
            'remember_token' => Str::random(10),
        ];
    }
}