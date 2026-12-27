<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make(env('SEED_DEFAULT_PASSWORD', 'password'));

        User::query()->updateOrCreate(
            ['email' => 'admin@uia.ac.id'],
            [
                'name' => 'H. Ahmad Ridwan',
                'password' => $password,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@uia.ac.id'],
            [
                'name' => 'Siti Nurhaliza, M.I.Kom.',
                'password' => $password,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
    }
}
