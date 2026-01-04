<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['id' => 1, 'parent_id' => 0, 'name' => 'Home', 'slug' => 'home'],
            ['id' => 2, 'parent_id' => 0, 'name' => 'All_books', 'slug' => 'all_books'],
            ['id' => 3, 'parent_id' => 0, 'name' => 'Special_Package', 'slug' => 'special_package'],
            ['id' => 4, 'parent_id' => 0, 'name' => 'Offer', 'slug' => 'offer'],
            ['id' => 5, 'parent_id' => 0, 'name' => 'Writer', 'slug' => 'writer'],
            ['id' => 6, 'parent_id' => 0, 'name' => 'Blog', 'slug' => 'blog'],
            ['id' => 7, 'parent_id' => 0, 'name' => 'manuscript submission', 'slug' => 'manuscript-submission'],
            ['id' => 8, 'parent_id' => 0, 'name' => 'Our Acitivities', 'slug' => 'our-acitivities'],
            ['id' => 9, 'parent_id' => 0, 'name' => 'About us', 'slug' => 'about-us'],
        ];

        foreach ($menus as $menu) {
            Menu::updateOrCreate(['id' => $menu['id']], $menu);
        }
    }
}
