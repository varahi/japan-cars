<?php

namespace Tests\Unit;

use App\Models\News;
use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminNewsControllerTest extends TestCase
{
    use RefreshDatabase; // Поддержка работы с базой данных

    /** @test */
    /** @test */
    public function it_can_create_news()
    {
        $user = User::factory()->create(); // Используем фабрику для создания пользователя
        $this->actingAs($user);

        $response = $this->post('/admin/news/create', [
            'title' => 'Test News',
            'teaser' => 'This is a teaser for the test news.',
            'datetime' => now()->format('Y-m-d H:i:s'),
            'author' => 'John Doe',
            'author_email' => 'john@example.com',
            'bodytext' => 'This is the body of the test news.',
            'html' => '<p>This is test HTML content.</p>',
            'categories' => [],
            'image' => null,
            'position' => 1,
            'is_hidden' => 'no',
            'slug' => 'test-news-slug-' . time(), // Уникальный slug
        ]);

        $response->assertStatus(302);

        // Проверка конечного результата
        $finalResponse = $this->followRedirects($response);
        $finalResponse->assertStatus(200); // или 201, в зависимости от конечного ответа
    }

    /** @test */
    public function it_can_update_news()
    {
        $news = News::create([
            'title' => 'Old Title',
            'datetime' => now(),
            'author' => 'John Doe',
            'is_hidden' => 0,
            'position' => 1,
        ]);

        $response = $this->put("/admin/news/{$news->id}", [
            'title' => 'Updated Title',
            'datetime' => now(),
            'author' => 'Jane Doe',
            'is_hidden' => 0,
            'position' => 1,
        ]);

        $response->assertStatus(200); // Ожидаем статус 200 (OK)
        $this->assertEquals('Updated Title', $news->fresh()->title); // Проверяем, что заголовок обновился
    }

    /** @test */
    public function it_can_delete_news()
    {
        $news = News::create([
            'title' => 'Test News',
            'datetime' => now(),
            'author' => 'John Doe',
            'is_hidden' => 0,
            'position' => 1,
        ]);

        $response = $this->delete("/admin/news/{$news->id}");

        $response->assertStatus(204); // Ожидаем статус 204 (No Content)
        $this->assertCount(0, News::all()); // Проверяем, что запись была удалена
    }

    /** @test */
    public function it_can_show_news()
    {
        $news = News::create([
            'title' => 'Test News',
            'datetime' => now(),
            'author' => 'John Doe',
            'is_hidden' => 0,
            'position' => 1,
        ]);

        $response = $this->get("/admin/news/{$news->id}");

        $response->assertStatus(200); // Ожидаем статус 200 (OK)
        $response->assertSee('Test News'); // Проверяем, что заголовок присутствует в ответе
    }

    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $this->assertTrue(true);
    }
}
