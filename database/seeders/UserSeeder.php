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
        DB::table('users')->insert(['name' => 'admin', 'email' => 'admin@email.com', 'password' => Hash::make('adminpass'), 'role_id' => 1]);
        DB::table('users')->insert(['name' => 'test', 'email' => 'test@email.com', 'password' => Hash::make('password'), 'role_id' => 2]);
        DB::table('users')->insert(['name' => 'test2', 'email' => 'test2@email.com', 'password' => Hash::make('password2'), 'role_id' => 2]);
    }
}
