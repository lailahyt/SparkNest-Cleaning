<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('sparknest.admin.email');
        $password = config('sparknest.admin.password');

        if (! $email || ! $password) {
            throw new RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD in .env before seeding.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config('sparknest.admin.name'),
                'password' => $password, // di-hash otomatis oleh cast 'hashed' di model User
            ],
        );
    }
}
