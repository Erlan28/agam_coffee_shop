<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Espresso',
                'description' => 'Strong and bold espresso shot.',
                'price' => 30000,
                'image' => 'espresso.jpg',
                'category' => 'coffee'
            ],
            [
                'name' => 'Cappuccino',
                'description' => 'Espresso with steamed milk and foam.',
                'price' => 40000,
                'image' => 'cappuccino.jpg',
                'category' => 'coffee'
            ],
            [
                'name' => 'Latte',
                'description' => 'Espresso with lots of steamed milk.',
                'price' => 45000,
                'image' => 'latte.jpg',
                'category' => 'coffee'
            ],
            [
                'name' => 'Mocha',
                'description' => 'Chocolate flavored coffee drink.',
                'price' => 50000,
                'image' => 'mocha.jpg',
                'category' => 'coffee'
            ],
            [
                'name' => 'Americano',
                'description' => 'Espresso diluted with hot water.',
                'price' => 35000,
                'image' => 'americano.jpg',
                'category' => 'coffee'
            ],
            [
                'name' => 'Iced Tea',
                'description' => 'Refreshing cold tea with ice.',
                'price' => 25000,
                'image' => 'iced-tea.jpg',
                'category' => 'non-coffee'
            ],
            [
                'name' => 'Iced Coffee',
                'description' => 'Refreshing cold brew coffee.',
                'price' => 35000,
                'image' => 'iced-coffee.jpg',
                'category' => 'non-coffee'
            ],
            [
                'name' => 'Croissant',
                'description' => 'Buttery and flaky pastry.',
                'price' => 35000,
                'image' => 'croissant.jpg',
                'category' => 'pastry'
            ],
            [
                'name' => 'Donut',
                'description' => 'Sweet glazed donut.',
                'price' => 20000,
                'image' => 'donut.jpg',
                'category' => 'pastry'
            ],
            [
                'name' => 'Chocolate Cake',
                'description' => 'Delicious chocolate cake slice.',
                'price' => 45000,
                'image' => 'chocolate-cake.jpg',
                'category' => 'pastry'
            ]
        ];
        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
