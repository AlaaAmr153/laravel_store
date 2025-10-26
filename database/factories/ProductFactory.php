<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
                $imageName = Storage::files('public/products_images');

        return [
            'name'=>$this->faker->words(3,true),
            'description'=>$this->faker->paragraph(),
            'price'=>$this->faker->randomFloat(2,5,500),
            'category_id'=>Category::inRandomOrder()->value('id'),
            'image'=>count($imageName) ? str_replace('public/', '', $this->faker->randomElement($imageName)) : null,
            'stock_quantity'=> $this->faker->numberBetween(0, 100),
            'is_active'=> $this->faker->boolean,

        ];
    }
}
