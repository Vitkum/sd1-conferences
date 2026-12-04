<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Jonas Jonaitis',
                'email' => 'client@example.com',
                'role' => 'client'
            ],
            [
                'name' => 'Rūta Petrauskaitė',
                'email' => 'employee@example.com',
                'role' => 'employee'
            ],
            [
                'name' => 'Matas Vitkus',
                'email' => 'admin@example.com',
                'role' => 'admin'
            ]
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('Password123!')
                ]
            );

            $role = Role::where('name', $data['role'])->first();

            $user->roles()->syncWithoutDetaching([$role->id]);
        }
    }
}
