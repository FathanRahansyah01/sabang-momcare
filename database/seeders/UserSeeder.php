<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Administrator',
            'email' => 'admin@momcare.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
        ]);

        \App\Models\User::create([
            'name' => 'Dr. Jane Doe',
            'email' => 'dokter@momcare.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'dokter',
        ]);
        
        \App\Models\User::create([
            'name' => 'Pasien Siti',
            'email' => 'siti@momcare.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'pasien',
        ]);
    }
}
