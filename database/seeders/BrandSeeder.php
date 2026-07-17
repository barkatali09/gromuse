<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [

            [
                'name' => 'Nestle',
                'slug' => 'nestle',
                'status' => true,
            ],

            [
                'name' => 'Unilever',
                'slug' => 'unilever',
                'status' => true,
            ],

            [
                'name' => 'Pepsi',
                'slug' => 'pepsi',
                'status' => true,
            ],

            [
                'name' => 'Coca Cola',
                'slug' => 'coca-cola',
                'status' => true,
            ],

            [
                'name' => 'National',
                'slug' => 'national',
                'status' => true,
            ],

            [
                'name' => 'Shan',
                'slug' => 'shan',
                'status' => true,
            ],

            [
                'name' => 'Fresh Farm',
                'slug' => 'fresh-farm',
                'status' => true,
            ],

        ];


        foreach ($brands as $brand) {

            Brand::create($brand);
        }
    }
}
