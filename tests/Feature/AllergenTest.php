<?php

namespace Tests\Feature;

use App\Models\Allergen;
use App\Models\Meal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllergenTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_allergens_index(): void
    {
        $response = $this->get(route('allergens.index'));
        $response->assertStatus(200);
        $response->assertViewIs('allergens.index');
    }

    public function test_can_create_allergen(): void
    {
        $allergenData = [
            'name' => 'Test Allergen',
            'code' => 'T1',
            'description' => 'Test description',
        ];

        $response = $this->withoutMiddleware()->post(route('allergens.store'), $allergenData);

        $response->assertRedirect(route('allergens.index'));
        $this->assertDatabaseHas('allergens', $allergenData);
    }

    public function test_can_update_allergen(): void
    {
        $allergen = Allergen::create([
            'name' => 'Original Name',
            'code' => 'O1',
            'description' => 'Original description',
        ]);

        $updatedData = [
            'name' => 'Updated Name',
            'code' => 'U1',
            'description' => 'Updated description',
        ];

        $response = $this->withoutMiddleware()->put(route('allergens.update', $allergen), $updatedData);

        $response->assertRedirect(route('allergens.index'));
        $this->assertDatabaseHas('allergens', $updatedData);
    }

    public function test_can_delete_allergen(): void
    {
        $allergen = Allergen::create([
            'name' => 'Delete Me',
            'code' => 'D1',
        ]);

        $response = $this->withoutMiddleware()->delete(route('allergens.destroy', $allergen));

        $response->assertRedirect(route('allergens.index'));
        $this->assertDatabaseMissing('allergens', ['id' => $allergen->id]);
    }

    public function test_meal_can_have_allergens(): void
    {
        $meal = Meal::create([
            'name' => 'Test Meal',
            'description' => 'Test description',
            'price' => 100.00,
        ]);

        $allergen1 = Allergen::create([
            'name' => 'Allergen 1',
            'code' => 'A1',
        ]);

        $allergen2 = Allergen::create([
            'name' => 'Allergen 2',
            'code' => 'A2',
        ]);

        $meal->allergens()->attach([$allergen1->id, $allergen2->id]);

        $this->assertCount(2, $meal->allergens);
        $this->assertTrue($meal->allergens->contains($allergen1));
        $this->assertTrue($meal->allergens->contains($allergen2));
    }

    public function test_allergen_code_must_be_unique(): void
    {
        Allergen::create([
            'name' => 'First Allergen',
            'code' => 'A1',
        ]);

        $response = $this->post(route('allergens.store'), [
            'name' => 'Second Allergen',
            'code' => 'A1', // Duplicate code
        ]);

        $response->assertInvalid(['code']);
    }
}

