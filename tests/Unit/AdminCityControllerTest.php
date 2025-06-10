<?php

namespace Tests\Unit;

use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminCityControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic unit test example.
     */
    public function test_can_create_city(): void
    {

        $user = User::factory()->create(); // Используем фабрику для создания пользователя
        $this->actingAs($user);

        $response = $this->post('/admin/cities/create', [
            'title' => 'Test City',
            'description' => 'This is a teaser for the test city.',
            'image' => null,
            'position' => 1,
            'is_hidden' => 'no',
            'slug' => 'test-city-slug-' . time(), // Уникальный slug
        ]);

        $response->assertStatus(302);

        // Проверка конечного результата
        $finalResponse = $this->followRedirects($response);
        $finalResponse->assertStatus(200); // или 201, в зависимости от конечного ответа
    }
}
