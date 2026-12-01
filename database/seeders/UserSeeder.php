<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'name'     => 'Admin Perpustakaan',
                'email'    => 'admin@perpustakaan.com',
                'password' => 'admin12345',
            ],
            [
                'name'     => 'Admin Tes',
                'email'    => 'admin@gmail.com',
                'password' => '12345678',
            ],
        ];

        foreach ($admins as $admin) {
            // Password otomatis di-hash oleh cast 'hashed' di model User.
            User::updateOrCreate(
                ['email' => $admin['email']],
                [
                    'name'              => $admin['name'],
                    'password'          => $admin['password'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
