<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'nama_lengkap' => 'Admin Kurikulum',
            'username'     => 'kurikulum',
            'password'     => Hash::make('rahasia123'),
            'role'         => 'kurikulum',
        ]);

        $this->command->info('Akun Kurikulum berhasil dibuat!');
    }
}
