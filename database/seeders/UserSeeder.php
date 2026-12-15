<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Clinic Administrator', 'email' => 'admin@masaclinic.test', 'role' => 'admin'],
            ['name' => 'Clinic Doctor', 'email' => 'doctor@masaclinic.test', 'role' => 'doctor'],
            ['name' => 'Clinic Receptionist', 'email' => 'receptionist@masaclinic.test', 'role' => 'receptionist'],
        ];

        foreach ($users as $attributes) {
            $role = $attributes['role'];
            unset($attributes['role']);

            $user = User::updateOrCreate(['email' => $attributes['email']], [
                'name' => $attributes['name'],
                'password' => Hash::make(config('seeders.default_password') ?: Str::random(40)),
                'email_verified_at' => now(),
            ]);

            $user->roles()->sync(Role::where('name', $role)->pluck('id'));
        }
    }
}
