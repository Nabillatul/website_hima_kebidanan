<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Membuat akun admin default.
     * PENTING: Ganti password setelah instalasi!
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@hima-kebidanan.test'],
            [
                'name'     => 'Admin Kominfo',
                'email'    => 'admin@hima-kebidanan.test',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );
    }
}
