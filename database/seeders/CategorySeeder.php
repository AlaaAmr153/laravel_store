<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Devices, gadgets, and tech accessories.',
                'image' => 'category_images/free-photo.jpg',
                'is_active' => 1,
            ],
            [
                'name' => 'Clothing',
                'description' => 'Men, women, and kids fashion wear.',
                'image' => 'category_images/free-photo.jpg',
                'is_active' => 1,
            ],
            [
                'name' => 'Home & Furniture',
                'description' => 'Furniture, decor, and home improvement items.',
                'image' => 'category_images/free-photo.jpg',
                'is_active' => 1,
            ],
            [
                'name' => 'Sports & Outdoors',
                'description' => 'Gear and accessories for fitness and outdoor activities.',
                'image' => 'category_images/free-photo.jpg',
                'is_active' => 1,
            ],
            [
                'name' => 'Books',
                'description' => 'Fiction, non-fiction, and educational books.',
                'image' => 'category_images/free-photo.jpg',
                'is_active' => 1,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']], // unique check
                $category
            );
        }
    }
}
