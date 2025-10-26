<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    // Randomly pick a type
    $types = ['product', 'category'];
    $type = $this->faker->randomElement($types);

    // Get a random instance of that type
    if ($type === 'product') {
        $commentable =Product::inRandomOrder()->first();
    } else {
        $commentable =Category::inRandomOrder()->first();
    }

    // Ensure it exists
    if (!$commentable) {
        throw new \Exception("No $type found. Seed them first.");
    }

    return [
        'content' => $this->faker->sentence(12),
        'author_name' => $this->faker->name(),
        'author_email' => $this->faker->safeEmail(),
        'commentable_id' => $commentable->id,
        'commentable_type' => get_class($commentable),
    ];
}

}
