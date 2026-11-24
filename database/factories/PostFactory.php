<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array{
        return [
            'user_id' => User::factory(),   
            'title' => fake()->sentence(4),
            'image' => fake()->randomElement(['axolotl.jpg', 'banana.jpg', 'chinchilla.jpg', 'hummingbird.jpg', 'informatics.jpg', 
            'octopus.jpg', 'organization.jpg', 'sea-otter.jpg', 'venus.jpg','wombat.jpg']),
            'image_alt' => fake()->sentence(3),
            'body' => fake()->paragraphs(3, true),
            'quote' => fake()->sentence(),
            'quote_translation' => fake()->sentence(),
        ];
    }
}
