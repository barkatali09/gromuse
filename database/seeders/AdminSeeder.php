<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Barkat',
            'email' => 'barkat.ali@enorness.org',
            'password' => Hash::make('Barkat@123'),
            'is_admin' => true
        ]);
    }
}
