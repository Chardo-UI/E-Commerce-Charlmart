<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void {
        User::updateOrCreate(
        ['email' => 'admin@neomart.local'],
        [
            'name' => 'NeoMart Admin',
            'password' => Hash::make('Admin#12345'), // statis
            'role' => 'admin',
        ]
        );
    }
}
