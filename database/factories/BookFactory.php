<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author_id' => \App\Models\Author::factory(),
            'title' => fake()->sentence(rand(2, 5), false),
            'isbn' => fake()->unique()->isbn13(),
            'description' => fake()->paragraph(4),
            'published_at' => fake()->dateTimeBetween('-50 years', 'now')->format('Y-m-d'),
            'genre' => fake()->randomElement(['Fiction', 'Non-Fiction', 'Mystery', 'Fantasy', 'Biography']),
        ];
    }
}
