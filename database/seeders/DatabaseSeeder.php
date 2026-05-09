<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Demo',
                'password' => Hash::make('password123'),
            ]
        );

        $electronics = Category::updateOrCreate(
            ['name' => 'Electronics'],
            ['description' => 'Electronic devices and accessories']
        );

        $stationery = Category::updateOrCreate(
            ['name' => 'Stationery'],
            ['description' => 'Office and school supplies']
        );

        Product::updateOrCreate(
            ['name' => 'Wireless Mouse'],
            [
                'category_id' => $electronics->id,
                'description' => 'Ergonomic wireless mouse',
                'price' => 150000,
                'stock' => 25,
                'internal_note' => 'Best seller item',
            ]
        );

        Product::updateOrCreate(
            ['name' => 'Notebook A5'],
            [
                'category_id' => $stationery->id,
                'description' => 'A5 lined notebook',
                'price' => 25000,
                'stock' => 100,
                'internal_note' => 'Restock every month',
            ]
        );
    }
}
