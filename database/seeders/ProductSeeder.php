<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catBanPhim = Category::where('name', 'Ban phim')->first()->id;
        $catChuot = Category::where('name', 'Chuot')->first()->id;
        $catManHinh = Category::where('name', 'Man hinh')->first()->id;

        // Insert đúng 8 SP CORE[cite: 2]
        $coreProducts = [
            ['category_id' => $catBanPhim, 'sku' => 'CORE-BP01', 'name' => 'Bàn phím cơ Akko', 'price' => 1500000, 'qty' => 5],
            ['category_id' => $catBanPhim, 'sku' => 'CORE-BP02', 'name' => 'Bàn phím Logitech', 'price' => 800000, 'qty' => 10],
            ['category_id' => $catChuot, 'sku' => 'CORE-CH01', 'name' => 'Chuột Razer DeathAdder', 'price' => 1200000, 'qty' => 7],
            ['category_id' => $catChuot, 'sku' => 'CORE-CH02', 'name' => 'Chuột Logitech G102', 'price' => 450000, 'qty' => 15],
            ['category_id' => $catChuot, 'sku' => 'CORE-CH03', 'name' => 'Chuột Zowie EC2', 'price' => 1800000, 'qty' => 4],
            ['category_id' => $catManHinh, 'sku' => 'CORE-MH01', 'name' => 'Màn hình Dell Ultrasharp', 'price' => 5500000, 'qty' => 3],
            ['category_id' => $catManHinh, 'sku' => 'CORE-MH02', 'name' => 'Màn hình LG 24inch', 'price' => 3200000, 'qty' => 8],
            ['category_id' => $catManHinh, 'sku' => 'CORE-MH03', 'name' => 'Màn hình ASUS TUF', 'price' => 4500000, 'qty' => 5],
        ];

        foreach ($coreProducts as $prod) {
            Product::create($prod);
        }

        // Thêm 20 Faker[cite: 2]
        $faker = Faker::create();
        $categoryIds = [$catBanPhim, $catChuot, $catManHinh];

        for ($i = 0; $i < 20; $i++) {
            Product::create([
                'category_id' => $categoryIds[array_rand($categoryIds)],
                'sku' => $faker->unique()->bothify('FAKER-????-####'), // sku unique[cite: 2]
                'name' => $faker->sentence(3),
                'price' => $faker->numberBetween(100000, 9000000), // price 100000–9000000[cite: 2]
                'qty' => $faker->numberBetween(1, 15), // qty 1–15[cite: 2]
                'description' => $faker->paragraph(),
            ]);
        }
    }
}

