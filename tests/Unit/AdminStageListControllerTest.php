<?php

namespace Tests\Unit;

use App\Models\News;
use App\Models\StageList;
use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminStageListControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_stage_list_item(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/admin/stages-list/create', [
            'title' => 'Test Stage list item',
            'description' => 'This is a Stage list item',
            'image' => null,
            'position' => 1,
            'is_hidden' => 'no',
        ]);

        $response->assertStatus(302);

        $finalResponse = $this->followRedirects($response);
        $finalResponse->assertStatus(200);
    }

    /** @test */
    public function test_can_update_stage_list_item()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $item = StageList::create([
            'title' => 'Old Title',
            'description' => 'Old description',
            'is_hidden' => 0,
            'position' => 1,
        ]);

        $response = $this->put("/admin/stages-list/{$item->id}", [
            'title' => 'Updated Title',
            'description' => 'New description',
            'is_hidden' => 0,
            'position' => 1,
        ]);

        $response->assertStatus(302);

        $finalResponse = $this->followRedirects($response);
        $finalResponse->assertStatus(200);

        //        $response->assertStatus(302);
        //
        //        $finalResponse = $this->followRedirects($response);
        //        $finalResponse->assertStatus(200);
        //
        //        // Теперь используем fresh() для получения актуальной записи из базы данных
        //        $item->refresh(); ; // Обновляем экземпляр $item, чтобы получить актуальные данные из базы
        //
        //        $this->assertEquals('Updated Title', $item->title); // Проверяем, что заголовок обновился
    }

    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $this->assertTrue(true);
    }
}
