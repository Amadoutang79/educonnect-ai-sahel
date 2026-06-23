<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Principal',
            'email' => 'admin@educonnect.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Moussa Diallo',
            'email' => 'enseignant@educonnect.com',
            'password' => Hash::make('password'),
            'role' => 'enseignant',
        ]);

        User::create([
            'name' => 'Amadou Sy',
            'email' => 'eleve@educonnect.com',
            'password' => Hash::make('password'),
            'role' => 'eleve',
        ]);
    }
}