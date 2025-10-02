<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $categories = [
            ['name' => 'Work',     'color' => '#ff0000'], 
            ['name' => 'Personal', 'color' => '#00ff00'], 
            ['name' => 'Shopping', 'color' => '#0000ff'], 
            ['name' => 'Learning', 'color' => '#ffa500'], 
        ];

        foreach ($categories as $data) {
            Category::create($data);
        }
    }
}
