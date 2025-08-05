<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Customer::create([
        'name' => 'ribi',
        'email' => 'ribibabu@gmail.com',
        'mobile' => 9089768987,
        'address' => "demo villa",
            ]
        
        );
    }
}
