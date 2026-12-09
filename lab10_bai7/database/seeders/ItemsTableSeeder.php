<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ItemsTableSeeder extends Seeder
{
    public function run(): void
    {
        $fake = Factory::create();
        $limit = 10;

        for ($i = 0; $i < $limit; $i++) {
            $title = $fake->name;
            DB::table('news')->insert([
                'title' => $title,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'email' => $fake->unique()->email,
                'description' => $fake->sentence(15),
                'slug' => Str::slug($title),
            ]);
        }
    }
}
