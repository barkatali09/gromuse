<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {

        $products = [


            [
                'category_id' => 1,
                'brand_id' => 7,
                'name' => 'Fresh Red Apples',
                'slug' => 'fresh-red-apples',
                'description' => 'Premium quality fresh red apples.',
                'price' => 5.99,
                'sale_price' => 4.99,
                'stock' => 100,
                'image' => 'products/apples.jpg',
                'status' => true,
            ],


            [
                'category_id' => 1,
                'brand_id' => 7,
                'name' => 'Fresh Bananas',
                'slug' => 'fresh-bananas',
                'description' => 'Sweet and fresh bananas.',
                'price' => 2.99,
                'sale_price' => null,
                'stock' => 150,
                'image' => 'products/bananas.jpg',
                'status' => true,
            ],



            [
                'category_id' => 2,
                'brand_id' => 7,
                'name' => 'Organic Tomatoes',
                'slug' => 'organic-tomatoes',
                'description' => 'Fresh organic tomatoes.',
                'price' => 3.50,
                'sale_price' => 2.99,
                'stock' => 80,
                'image' => 'products/tomatoes.jpg',
                'status' => true,
            ],



            [
                'category_id' => 2,
                'brand_id' => 7,
                'name' => 'Fresh Potatoes',
                'slug' => 'fresh-potatoes',
                'description' => 'Farm fresh potatoes.',
                'price' => 4.00,
                'sale_price' => null,
                'stock' => 200,
                'image' => 'products/potatoes.jpg',
                'status' => true,
            ],




            [
                'category_id' => 3,
                'brand_id' => 1,
                'name' => 'Nestle Milk 1 Liter',
                'slug' => 'nestle-milk-1-liter',
                'description' => 'Fresh dairy milk.',
                'price' => 2.50,
                'sale_price' => 2.20,
                'stock' => 100,
                'image' => 'products/milk.jpg',
                'status' => true,
            ],



            [
                'category_id' => 3,
                'brand_id' => 7,
                'name' => 'Fresh Farm Eggs',
                'slug' => 'fresh-farm-eggs',
                'description' => '12 fresh eggs pack.',
                'price' => 3.99,
                'sale_price' => null,
                'stock' => 70,
                'image' => 'products/eggs.jpg',
                'status' => true,
            ],




            [
                'category_id' => 7,
                'brand_id' => 5,
                'name' => 'National Nimco Mix',
                'slug' => 'national-nimco-mix',
                'description' => 'Crunchy snack mix.',
                'price' => 1.99,
                'sale_price' => 1.49,
                'stock' => 120,
                'image' => 'products/nimco.jpg',
                'status' => true,
            ],



            [
                'category_id' => 8,
                'brand_id' => 3,
                'name' => 'Pepsi Bottle',
                'slug' => 'pepsi-bottle',
                'description' => 'Refreshing Pepsi drink.',
                'price' => 1.50,
                'sale_price' => null,
                'stock' => 90,
                'image' => 'products/pepsi.jpg',
                'status' => true,
            ],



            [
                'category_id' => 8,
                'brand_id' => 4,
                'name' => 'Coca Cola Bottle',
                'slug' => 'coca-cola-bottle',
                'description' => 'Classic Coca Cola.',
                'price' => 1.50,
                'sale_price' => 1.20,
                'stock' => 100,
                'image' => 'products/coca-cola.jpg',
                'status' => true,
            ],




            [
                'category_id' => 11,
                'brand_id' => 6,
                'name' => 'Shan Biryani Masala',
                'slug' => 'shan-biryani-masala',
                'description' => 'Authentic biryani spice mix.',
                'price' => 1.80,
                'sale_price' => null,
                'stock' => 60,
                'image' => 'products/shan-biryani.jpg',
                'status' => true,
            ],



            [
                'category_id' => 11,
                'brand_id' => 5,
                'name' => 'National Ketchup',
                'slug' => 'national-ketchup',
                'description' => 'Tomato ketchup bottle.',
                'price' => 2.20,
                'sale_price' => 1.99,
                'stock' => 50,
                'image' => 'products/ketchup.jpg',
                'status' => true,
            ],




            [
                'category_id' => 12,
                'brand_id' => 2,
                'name' => 'Dove Shampoo',
                'slug' => 'dove-shampoo',
                'description' => 'Smooth and nourishing shampoo.',
                'price' => 6.99,
                'sale_price' => 5.99,
                'stock' => 40,
                'image' => 'products/shampoo.jpg',
                'status' => true,
            ],


        ];



        foreach ($products as $product) {

            Product::create($product);
        }
    }
}
