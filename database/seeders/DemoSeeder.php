<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        User::factory()->create([
            'name' => 'Kasir',
            'email' => 'kasir@cafe.test',
            'password' => bcrypt('password')
        ]);

        $coffee = Category::create(['name' => 'Coffee']);
        $snack  = Category::create(['name' => 'Snack']);

        Product::create(['category_id' => $coffee->id, 'name' => 'Americano', 'price' => 18000, 'description' => 'Hot/Cold']);
        Product::create(['category_id' => $coffee->id, 'name' => 'Cappuccino', 'price' => 22000]);
        Product::create(['category_id' => $snack->id, 'name' => 'Croissant', 'price' => 15000]);
    }
}
