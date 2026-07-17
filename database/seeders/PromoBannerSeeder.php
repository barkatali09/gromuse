<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PromoBanner;

class PromoBannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PromoBanner::create([

            'title' => 'Get 20% Off Your First Order',

            'description' => 'Fresh groceries at affordable prices.',

            'discount' => '20%',

            'button_text' => 'Shop Now',

            'button_url' => '/shop',

            'status' => true

        ]);
    }
}
