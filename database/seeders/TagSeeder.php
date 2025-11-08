<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;'); //kenapa harus pake ini?
        DB::table('tags')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;'); //kenapa harus pake ini?

        $tags = [
            'laravel',
            'php',
            'mysql',
            'html',
            'css',
            'javascript',
        ];

        foreach ($tags as $tag) { //kenapa foreach bisa mengambil data dari array tags padahal disini dia hanya membuat data syntac tags seperti umumnya?
            Tag::create([
                'name' => $tag
            ]);
        }
    }
}
