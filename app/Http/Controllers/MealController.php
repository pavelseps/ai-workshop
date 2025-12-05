<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMealRequest;
use App\Http\Requests\UpdateMealRequest;
use App\Models\Meal;
use App\Services\FilterService;
use App\Services\SortingService;
use Illuminate\Http\Request;

class MealController extends Controller
{
    public function __construct(
        protected SortingService $sortingService,
        protected FilterService $filterService
    ) {}

    public function index(Request $request)
    {
        $sortingParams = $this->sortingService->getSortingParameters(
            $request,
            ['name', 'price', 'created_at'],
            'name',
            'asc'
        );

        $query = Meal::query();

        $query = $this->filterService->applyTextFilters(
            $query,
            $request,
            ['name', 'description']
        );

        $query = $this->filterService->applyRangeFilter(
            $query,
            $request,
            'price',
            'price_from',
            'price_to'
        );

        $query = $this->sortingService->applySorting(
            $query,
            $sortingParams['sort_by'],
            $sortingParams['sort_order']
        );

        return view('meals.index', [
            'meals' => $query->with('allergens')->get(),
            'sortBy' => $sortingParams['sort_by'],
            'sortOrder' => $sortingParams['sort_order'],
            'filters' => $request->only(['name', 'description', 'price_from', 'price_to']),
        ]);
    }

    public function create()
    {
        return view('meals.create', [
            'allergens' => \App\Models\Allergen::all(),
            'units' => \App\Unit::cases(),
        ]);
    }

    public function store(StoreMealRequest $request)
    {
        $meal = Meal::create($request->validated());
        $meal->allergens()->sync($request->input('allergens', []));

        // Handle ingredients
        if ($request->has('ingredients')) {
            foreach ($request->input('ingredients') as $ingredient) {
                $meal->ingredients()->create([
                    'name' => $ingredient['name'],
                    'quantity' => $ingredient['quantity'],
                    'unit' => $ingredient['unit'],
                ]);
            }
        }

        return redirect()
            ->route('meals.index')
            ->with('success', 'Jídlo bylo úspěšně vytvořeno.');
    }

    public function show(Meal $meal)
    {
        return view('meals.show', compact('meal'));
    }

    public function edit(Meal $meal)
    {
        return view('meals.edit', [
            'meal' => $meal,
            'allergens' => \App\Models\Allergen::all(),
            'units' => \App\Unit::cases(),
        ]);
    }

    public function update(UpdateMealRequest $request, Meal $meal)
    {
        $meal->update($request->validated());
        $meal->allergens()->sync($request->input('allergens', []));

        // Handle ingredients - delete all and recreate
        $meal->ingredients()->delete();

        if ($request->has('ingredients')) {
            foreach ($request->input('ingredients') as $ingredient) {
                $meal->ingredients()->create([
                    'name' => $ingredient['name'],
                    'quantity' => $ingredient['quantity'],
                    'unit' => $ingredient['unit'],
                ]);
            }
        }

        return redirect()
            ->route('meals.index')
            ->with('success', 'Jídlo bylo úspěšně aktualizováno.');
    }

    public function destroy(Meal $meal)
    {
        $meal->delete();

        return redirect()
            ->route('meals.index')
            ->with('success', 'Jídlo bylo úspěšně smazáno.');
    }
}
