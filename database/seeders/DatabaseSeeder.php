<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'name'     => 'Admin English Club',
            'email'    => 'admin@englishclub.com',
            'password' => Hash::make('password123'),
        ]);
    }
}