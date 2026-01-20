<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            ['name' => 'Kopi Hitam', 'price' => 15000, 'category' => 'Kopi', 'stok' => 50],
            ['name' => 'Kopi Susu', 'price' => 18000, 'category' => 'Kopi', 'stok' => 40],
            ['name' => 'Cappuccino', 'price' => 22000, 'category' => 'Kopi', 'stok' => 35],
            ['name' => 'Latte', 'price' => 20000, 'category' => 'Kopi', 'stok' => 38],
            ['name' => 'Mocha', 'price' => 25000, 'category' => 'Kopi', 'stok' => 30],
            ['name' => 'Americano', 'price' => 18000, 'category' => 'Kopi', 'stok' => 45],
            ['name' => 'Teh Panas', 'price' => 12000, 'category' => 'Minuman', 'stok' => 60],
            ['name' => 'Teh Dingin', 'price' => 13000, 'category' => 'Minuman', 'stok' => 55],
            ['name' => 'Chocolate Panas', 'price' => 16000, 'category' => 'Minuman', 'stok' => 40],
            ['name' => 'Chocolate Dingin', 'price' => 17000, 'category' => 'Minuman', 'stok' => 38],
            ['name' => 'Roti Tawar', 'price' => 10000, 'category' => 'Makanan', 'stok' => 25],
            ['name' => 'Croissant', 'price' => 15000, 'category' => 'Makanan', 'stok' => 20],
            ['name' => 'Donat', 'price' => 8000, 'category' => 'Makanan', 'stok' => 30],
            ['name' => 'Kue Lapis', 'price' => 12000, 'category' => 'Makanan', 'stok' => 15],
            ['name' => 'Sandwich', 'price' => 18000, 'category' => 'Makanan', 'stok' => 20],
            ['name' => 'Nasi Goreng', 'price' => 25000, 'category' => 'Makanan', 'stok' => 10],
            ['name' => 'Mie Goreng', 'price' => 20000, 'category' => 'Makanan', 'stok' => 12],
            ['name' => 'Salad', 'price' => 18000, 'category' => 'Makanan', 'stok' => 15],
        ];

        foreach ($menus as $menu) {
            DB::table('menus')->insert(array_merge($menu, [
                'description' => '',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
