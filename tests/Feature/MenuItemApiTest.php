<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuItemApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_menu_items(): void
    {
        MenuItem::factory()->count(3)->create();

        $this->getJson('/api/menu-items')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_it_creates_a_menu_item(): void
    {
        $payload = [
            'name' => 'Ramen de birria',
            'description' => 'Caldo especiado con res, fideos artesanales y cebolla curtida.',
            'category' => 'Especiales',
            'price' => 14.99,
            'is_available' => true,
            'preparation_time_minutes' => 20,
        ];

        $this->postJson('/api/menu-items', $payload)
            ->assertCreated()
            ->assertJsonPath('data.name', 'Ramen de birria');

        $this->assertDatabaseHas('menu_items', [
            'name' => 'Ramen de birria',
            'category' => 'Especiales',
        ]);
    }

    public function test_it_updates_a_menu_item(): void
    {
        $menuItem = MenuItem::factory()->create(['price' => 10.00]);

        $this->patchJson("/api/menu-items/{$menuItem->id}", ['price' => 12.50])
            ->assertOk()
            ->assertJsonPath('data.price', 12.5);
    }

    public function test_it_filters_menu_items_by_category(): void
    {
        MenuItem::factory()->create(['category' => 'Bebidas']);
        MenuItem::factory()->create(['category' => 'Postres']);

        $this->getJson('/api/menu-items/category/Bebidas')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.category', 'Bebidas');
    }

    public function test_it_deletes_a_menu_item(): void
    {
        $menuItem = MenuItem::factory()->create();

        $this->deleteJson("/api/menu-items/{$menuItem->id}")
            ->assertNoContent();

        $this->assertSoftDeleted('menu_items', ['id' => $menuItem->id]);
    }
}
