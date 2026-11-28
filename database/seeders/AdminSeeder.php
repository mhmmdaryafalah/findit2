<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (empty($password)) {
            throw new \RuntimeException(
                'ADMIN_PASSWORD belum diatur di file .env'
            );
        }

        User::updateOrCreate(
            ['email' => 'admin@findit.unisnu.ac.id'],
            [
                'name' => 'Admin FindIt',
                'password' => Hash::make($password),
                'is_admin' => true,
            ]
        );
    }
}