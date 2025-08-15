<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email'=>'admin@demo.com'], [
            'name'=>'Admin User','password'=>Hash::make('password'),'role'=>'admin'
        ]);
        User::updateOrCreate(['email'=>'teacher@demo.com'], [
            'name'=>'Teacher One','password'=>Hash::make('password'),'role'=>'teacher'
        ]);
        User::updateOrCreate(['email'=>'student@demo.com'], [
            'name'=>'Student One','password'=>Hash::make('password'),
            'role'=>'student','student_id'=>'DIU-2025-001'
        ]);
    }
}

