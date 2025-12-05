<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\Meal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IngredientTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_meal_with_ingredients(): void
    {
        $response = $this->post(route('meals.store'), [
            'name' => 'Test Meal',
            'description' => 'Test Description',
            'price' => 100.50,
            'ingredients' => ['Flour', 'Sugar', 'Eggs']
        ]);

        $response->assertRedirect(route('meals.index'));

        $meal = Meal::where('name', 'Test Meal')->first();
        $this->assertNotNull($meal);
        $this->assertCount(3, $meal->ingredients);
        $this->assertEquals('Flour', $meal->ingredients[0]->name);
    }

    public function test_can_update_meal_ingredients(): void
    {
        $meal = Meal::create([
            'name' => 'Original Meal',
            'price' => 50.00
        ]);

        $meal->ingredients()->create(['name' => 'Old Ingredient']);

        $response = $this->put(route('meals.update', $meal), [
            'name' => 'Updated Meal',
            'price' => 75.00,
            'ingredients' => ['New Ingredient 1', 'New Ingredient 2']
        ]);

        $response->assertRedirect(route('meals.index'));

        $meal->refresh();
        $this->assertCount(2, $meal->ingredients);
        $this->assertEquals('New Ingredient 1', $meal->ingredients[0]->name);
    }

    public function test_api_can_list_meal_ingredients(): void
    {
        $meal = Meal::create([
            'name' => 'Test Meal',
            'price' => 100.00
        ]);

        $meal->ingredients()->create(['name' => 'Ingredient 1']);
        $meal->ingredients()->create(['name' => 'Ingredient 2']);

        $response = $this->getJson("/api/meals/{$meal->id}/ingredients");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    ['name' => 'Ingredient 1'],
                    ['name' => 'Ingredient 2']
                ]
            ]);
    }

    public function test_api_can_add_ingredient_to_meal(): void
    {
        $meal = Meal::create([
            'name' => 'Test Meal',
            'price' => 100.00
        ]);

        $response = $this->postJson("/api/meals/{$meal->id}/ingredients", [
            'name' => 'New Ingredient'
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Ingredience byla úspěšně přidána.',
                'data' => [
                    'name' => 'New Ingredient'
                ]
            ]);

        $this->assertDatabaseHas('ingredients', [
            'meal_id' => $meal->id,
            'name' => 'New Ingredient'
        ]);
    }

    public function test_api_can_update_ingredient(): void
    {
        $meal = Meal::create(['name' => 'Test Meal', 'price' => 100.00]);
        $ingredient = $meal->ingredients()->create(['name' => 'Old Name']);

        $response = $this->putJson("/api/ingredients/{$ingredient->id}", [
            'name' => 'Updated Name'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Ingredience byla úspěšně aktualizována.'
            ]);

        $this->assertDatabaseHas('ingredients', [
            'id' => $ingredient->id,
            'name' => 'Updated Name'
        ]);
    }

    public function test_api_can_delete_ingredient(): void
    {
        $meal = Meal::create(['name' => 'Test Meal', 'price' => 100.00]);
        $ingredient = $meal->ingredients()->create(['name' => 'To Delete']);

        $response = $this->deleteJson("/api/ingredients/{$ingredient->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Ingredience byla úspěšně smazána.'
            ]);

        $this->assertDatabaseMissing('ingredients', [
            'id' => $ingredient->id
        ]);
    }

    public function test_ingredients_are_deleted_when_meal_is_deleted(): void
    {
        $meal = Meal::create(['name' => 'Test Meal', 'price' => 100.00]);
        $ingredient = $meal->ingredients()->create(['name' => 'Ingredient']);

        $meal->delete();

        $this->assertDatabaseMissing('ingredients', [
            'id' => $ingredient->id
        ]);
    }

    public function test_can_view_meal_with_ingredients(): void
    {
        $meal = Meal::create(['name' => 'Test Meal', 'price' => 100.00]);
        $meal->ingredients()->create(['name' => 'Ingredient 1']);
        $meal->ingredients()->create(['name' => 'Ingredient 2']);

        $response = $this->get(route('meals.show', $meal));

        $response->assertStatus(200)
            ->assertSee('Ingredient 1')
            ->assertSee('Ingredient 2');
    }
}
