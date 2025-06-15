<?php

namespace Database\Factories;

use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Review>
 */
class ReviewFactory extends Factory
{

    protected $model = Review::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author' => 'Test author',
            'description' => 'This is a teaser for the test review.',
            'image' => null,
            'position' => 1,
            'is_hidden' => false, // Используйте true или false
            'slug' => 'test-review-slug-' . time(),
        ];
    }
}
