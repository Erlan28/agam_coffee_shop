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
                'image' => 'espresso.jpg'
            ],
            [
                'name' => 'Cappuccino',
                'description' => 'Espresso with steamed milk and foam.',
                'price' => 40000,
                'image' => 'cappuccino.jpg'
            ],
            [
                'name' => 'Latte',
                'description' => 'Espresso with lots of steamed milk.',
                'price' => 45000,
                'image' => 'latte.jpg'
            ],
            [
                'name' => 'Mocha',
                'description' => 'Chocolate flavored coffee drink.',
                'price' => 50000,
                'image' => 'mocha.jpg'
            ],
            [
                'name' => 'Americano',
                'description' => 'Espresso diluted with hot water.',
                'price' => 35000,
                'image' => 'americano.jpg'
            ]
        ];
        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
