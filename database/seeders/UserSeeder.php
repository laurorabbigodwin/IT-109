<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Test User',
            'username' => 'testuser',                 // required
            'email' => 'test@example.com',
            'password' => Hash::make('Password123!'),
            'google_id' => null,                      // optional
            'avatar' => null,                         // optional
            'email_verified_at' => Carbon::now(),     // recommended
            'remember_token' => Str::random(10),      // Laravel default
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
