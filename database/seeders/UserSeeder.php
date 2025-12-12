<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert(['name' => 'test', 'email' => 'test@email.com', 'password' => Hash::make('password')]);
        DB::table('users')->insert(['name' => 'test2', 'email' => 'test2@email.com', 'password' => Hash::make('password2')]);
    }
}
