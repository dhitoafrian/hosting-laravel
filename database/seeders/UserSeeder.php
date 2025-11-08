<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{

    public function run(): void
    {
        DB::table('users')->truncate();

        User::factory()
        ->count(5)
        ->create();
        // DB::table('users')->insert([
        //     'name' => 'admin',
        //     'email' => 'admin@gmail.com',
        //     'password' => Hash::make('password'),
        // ]);


        // DB::table('users')->insert([
        //     'name' => 'users1',
        //     'email' => 'users$@mail.com',
        //     'password' => Hash::make('password'),
        // ]);


    }
}
