<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [

            [
                'name' => 'Fresh Fruits',
                'slug' => 'fresh-fruits',
                'image' => 'categories/fruits.jpg',
                'status' => true,
            ],

            [
                'name' => 'Fresh Vegetables',
                'slug' => 'fresh-vegetables',
                'image' => 'categories/vegetables.jpg',
                'status' => true,
            ],

            [
                'name' => 'Dairy & Eggs',
                'slug' => 'dairy-eggs',
                'image' => 'categories/dairy.jpg',
                'status' => true,
            ],

            [
                'name' => 'Meat & Seafood',
                'slug' => 'meat-seafood',
                'image' => 'categories/meat.jpg',
                'status' => true,
            ],

            [
                'name' => 'Bakery',
                'slug' => 'bakery',
                'image' => 'categories/bakery.jpg',
                'status' => true,
            ],

            [
                'name' => 'Breakfast',
                'slug' => 'breakfast',
                'image' => 'categories/breakfast.jpg',
                'status' => true,
            ],

            [
                'name' => 'Snacks',
                'slug' => 'snacks',
                'image' => 'categories/snacks.jpg',
                'status' => true,
            ],

            [
                'name' => 'Beverages',
                'slug' => 'beverages',
                'image' => 'categories/beverages.jpg',
                'status' => true,
            ],

            [
                'name' => 'Frozen Foods',
                'slug' => 'frozen-foods',
                'image' => 'categories/frozen.jpg',
                'status' => true,
            ],

            [
                'name' => 'Organic Products',
                'slug' => 'organic-products',
                'image' => 'categories/organic.jpg',
                'status' => true,
            ],

            [
                'name' => 'Cooking Essentials',
                'slug' => 'cooking-essentials',
                'image' => 'categories/essentials.jpg',
                'status' => true,
            ],

            [
                'name' => 'Personal Care',
                'slug' => 'personal-care',
                'image' => 'categories/personal-care.jpg',
                'status' => true,
            ],

        ];


        foreach ($categories as $category) {

            Category::create($category);
        }
    }
}
