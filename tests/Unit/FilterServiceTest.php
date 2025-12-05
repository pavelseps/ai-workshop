<?php

namespace Tests\Unit;

use App\Services\FilterService;
use App\Models\Meal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class FilterServiceTest extends TestCase
{
    use RefreshDatabase;

    protected FilterService $filterService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->filterService = new FilterService();
    }

    public function test_apply_like_filter(): void
    {
        // Create test meals
        Meal::factory()->create(['name' => 'Chicken Soup']);
        Meal::factory()->create(['name' => 'Beef Stew']);
        Meal::factory()->create(['name' => 'Chicken Wings']);

        $request = Request::create('/', 'GET', ['name' => 'Chicken']);
        $filterConfig = ['name' => ['type' => 'like']];

        $query = Meal::query();
        $query = $this->filterService->applyFilters($query, $request, $filterConfig);
        $results = $query->get();

        $this->assertEquals(2, $results->count());
        $this->assertTrue($results->contains('name', 'Chicken Soup'));
        $this->assertTrue($results->contains('name', 'Chicken Wings'));
    }

    public function test_apply_equals_filter(): void
    {
        // Create test meals
        $meal1 = Meal::factory()->create(['price' => 100]);
        $meal2 = Meal::factory()->create(['price' => 200]);
        $meal3 = Meal::factory()->create(['price' => 100]);

        $request = Request::create('/', 'GET', ['price' => 100]);
        $filterConfig = ['price' => ['type' => 'equals']];

        $query = Meal::query();
        $query = $this->filterService->applyFilters($query, $request, $filterConfig);
        $results = $query->get();

        $this->assertEquals(2, $results->count());
    }

    public function test_apply_greater_than_or_equal_filter(): void
    {
        // Create test meals
        Meal::factory()->create(['price' => 50]);
        Meal::factory()->create(['price' => 100]);
        Meal::factory()->create(['price' => 150]);

        $request = Request::create('/', 'GET', ['price_from' => 100]);
        $filterConfig = ['price_from' => ['type' => 'greater_than_or_equal', 'column' => 'price']];

        $query = Meal::query();
        $query = $this->filterService->applyFilters($query, $request, $filterConfig);
        $results = $query->get();

        $this->assertEquals(2, $results->count());
    }

    public function test_apply_less_than_or_equal_filter(): void
    {
        // Create test meals
        Meal::factory()->create(['price' => 50]);
        Meal::factory()->create(['price' => 100]);
        Meal::factory()->create(['price' => 150]);

        $request = Request::create('/', 'GET', ['price_to' => 100]);
        $filterConfig = ['price_to' => ['type' => 'less_than_or_equal', 'column' => 'price']];

        $query = Meal::query();
        $query = $this->filterService->applyFilters($query, $request, $filterConfig);
        $results = $query->get();

        $this->assertEquals(2, $results->count());
    }

    public function test_apply_multiple_filters(): void
    {
        // Create test meals
        Meal::factory()->create(['name' => 'Chicken Soup', 'price' => 80]);
        Meal::factory()->create(['name' => 'Chicken Wings', 'price' => 120]);
        Meal::factory()->create(['name' => 'Beef Stew', 'price' => 110]);

        $request = Request::create('/', 'GET', [
            'name' => 'Chicken',
            'price_from' => 100,
        ]);

        $filterConfig = [
            'name' => ['type' => 'like'],
            'price_from' => ['type' => 'greater_than_or_equal', 'column' => 'price'],
        ];

        $query = Meal::query();
        $query = $this->filterService->applyFilters($query, $request, $filterConfig);
        $results = $query->get();

        $this->assertEquals(1, $results->count());
        $this->assertEquals('Chicken Wings', $results->first()->name);
    }

    public function test_get_active_filters(): void
    {
        $request = Request::create('/', 'GET', [
            'name' => 'Chicken',
            'price_from' => 100,
            'other_param' => 'ignored',
        ]);

        $filterConfig = [
            'name' => ['type' => 'like'],
            'price_from' => ['type' => 'greater_than_or_equal', 'column' => 'price'],
            'price_to' => ['type' => 'less_than_or_equal', 'column' => 'price'],
        ];

        $activeFilters = $this->filterService->getActiveFilters($request, $filterConfig);

        $this->assertCount(2, $activeFilters);
        $this->assertEquals('Chicken', $activeFilters['name']);
        $this->assertEquals(100, $activeFilters['price_from']);
        $this->assertArrayNotHasKey('price_to', $activeFilters);
        $this->assertArrayNotHasKey('other_param', $activeFilters);
    }

    public function test_ignores_empty_filters(): void
    {
        // Create test meals
        Meal::factory()->create(['name' => 'Chicken Soup']);
        Meal::factory()->create(['name' => 'Beef Stew']);

        $request = Request::create('/', 'GET', ['name' => '']);
        $filterConfig = ['name' => ['type' => 'like']];

        $query = Meal::query();
        $query = $this->filterService->applyFilters($query, $request, $filterConfig);
        $results = $query->get();

        $this->assertEquals(2, $results->count());
    }
}

