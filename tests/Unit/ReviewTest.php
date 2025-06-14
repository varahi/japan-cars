<?php

namespace Tests\Unit;

use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_review()
    {
        // Определяем данные для создания отзыва
        $data = [
            'author' => 'Test author',
            'description' => 'This is a teaser for the test review.',
            'image' => null,
            'position' => 1,
            'is_hidden' => false,
            'slug' => 'test-review-slug-' . time(),
        ];

        // Создаем запись в таблице reviews
        $review = Review::create($data);

        // Убеждаемся, что запись была успешно создана
        $this->assertDatabaseHas('reviews', [
            'author' => 'Test author',
            'description' => 'This is a teaser for the test review.',
            'position' => 1,
            'is_hidden' => false,
            'slug' => $review->slug, // Проверяем slug, который был сгенерирован автоматически
        ]);
    }
}
