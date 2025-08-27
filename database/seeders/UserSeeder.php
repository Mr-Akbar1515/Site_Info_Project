<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Director User
        $director = User::factory()->create([
            'name' => 'Director User',
            'email' => 'director@example.com',
            'password' => Hash::make('password'),
        ]);
        $director->assignRole('Director');

        // Create Surveyor User
        $surveyor = User::factory()->create([
            'name' => 'Surveyor User',
            'email' => 'surveyor@example.com',
            'password' => Hash::make('password'),
        ]);
        $surveyor->assignRole('Surveyor');
    }
}
