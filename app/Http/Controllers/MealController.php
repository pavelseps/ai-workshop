<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMealRequest;
use App\Http\Requests\UpdateMealRequest;
use App\Models\Meal;
use App\Services\SortingService;
use App\Services\FilterService;
use Illuminate\Http\Request;

class MealController extends Controller
{
    protected SortingService $sortingService;
    protected FilterService $filterService;

    public function __construct(SortingService $sortingService, FilterService $filterService)
    {
        $this->sortingService = $sortingService;
        $this->filterService = $filterService;
    }

    public function index(Request $request)
    {
        $sortingParameters = $this->sortingService->getSortingParameters(
            $request,
            ['name', 'price', 'created_at'],
            'name',
            'asc'
        );

        $query = Meal::query();

        // Define filter configuration
        $filterConfig = [
            'name' => ['type' => 'like'],
            'description' => ['type' => 'like'],
            'price_from' => ['type' => 'greater_than_or_equal', 'column' => 'price'],
            'price_to' => ['type' => 'less_than_or_equal', 'column' => 'price'],
        ];

        // Apply filters using FilterService
        $query = $this->filterService->applyFilters($query, $request, $filterConfig);

        $query = $this->sortingService->applySorting($query, $sortingParameters['sort_by'], $sortingParameters['sort_direction']);
        $meals = $query->with('allergens', 'ingredients')->get();

        return view('meals.index', [
            'meals' => $meals,
            'sortBy' => $sortingParameters['sort_by'],
            'sortDirection' => $sortingParameters['sort_direction'],
            'filters' => $this->filterService->getActiveFilters($request, $filterConfig),
        ]);
    }

    public function create()
    {
        return view('meals.create');
    }

    public function store(StoreMealRequest $request)
    {
        $meal = Meal::create($request->validated());

        if ($request->has('allergens')) {
            $meal->allergens()->sync($request->allergens);
        }

        // Handle ingredients
        if ($request->has('ingredients')) {
            $ingredients = array_filter($request->ingredients, function($ingredient) {
                return !empty(trim($ingredient));
            });

            foreach ($ingredients as $ingredientName) {
                $meal->ingredients()->create(['name' => trim($ingredientName)]);
            }
        }

        return redirect()->route('meals.index')
            ->with('success', 'Jídlo bylo úspěšně vytvořeno.');
    }

    public function show(Meal $meal)
    {
        $meal->load('allergens', 'ingredients');
        return view('meals.show', compact('meal'));
    }

    public function edit(Meal $meal)
    {
        $meal->load('allergens', 'ingredients');
        return view('meals.edit', compact('meal'));
    }

    public function update(UpdateMealRequest $request, Meal $meal)
    {
        $meal->update($request->validated());

        if ($request->has('allergens')) {
            $meal->allergens()->sync($request->allergens);
        } else {
            $meal->allergens()->sync([]);
        }

        // Handle ingredients - delete old ones and add new ones
        $meal->ingredients()->delete();

        if ($request->has('ingredients')) {
            $ingredients = array_filter($request->ingredients, function($ingredient) {
                return !empty(trim($ingredient));
            });

            foreach ($ingredients as $ingredientName) {
                $meal->ingredients()->create(['name' => trim($ingredientName)]);
            }
        }

        return redirect()->route('meals.index')
            ->with('success', 'Jídlo bylo úspěšně aktualizováno.');
    }

    public function destroy(Meal $meal)
    {
        $meal->delete();

        return redirect()->route('meals.index')
            ->with('success', 'Jídlo bylo úspěšně smazáno.');
    }
}
