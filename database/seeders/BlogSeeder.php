<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('blogs')-> truncate();


        Blog::factory()
        ->count(30)
        ->create();

        // DB::table('blogs')->insert([
        //     'title' => 'title 1',
        //     'description' => 'ini desc 1',
        // ]);

        // DB::table('blogs')->insert([
        //     'title' => 'title 2',
        //     'description' => 'ini desc 2',
        // ]);

        // DB::table('blogs')->insert([
        //     'title' => 'title 3',
        //     'description' => 'ini desc 3',
        // ]);

        // DB::table('blogs')->insert([
        //     'title' => 'title 4',
        //     'description' => 'ini desc 4',
        // ]);

    }
}
