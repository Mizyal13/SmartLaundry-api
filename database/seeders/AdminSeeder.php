<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Keterangan perubahan:
     * - Buat 1 akun admin default.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@laundry.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'ADMIN',
            ]
        );
    }
}
