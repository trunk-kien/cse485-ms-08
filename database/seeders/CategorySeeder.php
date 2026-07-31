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
            ['name' => 'Ban phim', 'description' => 'Danh muc Ban phim'],
            ['name' => 'Chuot', 'description' => 'Danh muc Chuot'],
            ['name' => 'Man hinh', 'description' => 'Danh muc Man hinh'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
