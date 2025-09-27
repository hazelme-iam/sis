<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // ✅ add this

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Example factory user
        

      
        // Faculty
        User::create([
            'name' => 'Faculty User',
            'email' => 'faculty@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'faculty',
        ]);

        // Student
        User::create([
            'name' => 'Student User',
            'email' => 'student@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // Registrar
        User::create([
            'name' => 'Registrar User',
            'email' => 'registrar@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'registrar',
        ]);
    }
}
