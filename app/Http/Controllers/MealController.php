<?php

namespace App\Http\Controllers;

use App\Http\Requests\MealRequest;
use App\Models\Allergen;
use App\Models\Ingredient;
use App\Models\Meal;
use App\Services\FilterService;
use App\Services\Sorting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MealController extends Controller
{
    protected FilterService $filterService;

    /** @phpstan-ignore shipmonk.deadMethod */
    public function __construct(FilterService $filterService)
    {
        $this->filterService = $filterService;
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function index(Request $request): View
    {
        $query = $this->filterService->apply(
            Meal::query(),
            $request,
            Meal::class
        );

        $sortConfig = Sorting::apply($query, $request, Meal::class);
        $meals = $query->with(['allergens', 'ingredients'])->get();

        return view('meals.index', [
            'meals' => $meals,
            'sortBy' => $sortConfig->getSortBy(),
            'sortDirection' => $sortConfig->getSortDirection(),
            'filters' => $request->only(['name', 'description', 'price_from', 'price_to']),
        ]);
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function create(): View
    {
        $allergens = Allergen::orderBy('name')->get();

        return view('meals.create', compact('allergens'));
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function store(MealRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $meal = Meal::create($validated);

        // Sync allergens
        if (isset($validated['allergens']) && is_array($validated['allergens'])) {
            $meal->allergens()->sync($validated['allergens']);
        }

        // Handle ingredients - create new ones and sync
        if (isset($validated['ingredients']) && is_array($validated['ingredients'])) {
            $ingredientIds = [];
            foreach ($validated['ingredients'] as $ingredientName) {
                $ingredient = Ingredient::firstOrCreate(['name' => $ingredientName]);
                $ingredientIds[] = $ingredient->id;
            }
            $meal->ingredients()->sync($ingredientIds);
        }

        return redirect()->route('meals.index')
            ->with('success', 'Jídlo bylo úspěšně vytvořeno.');
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function show(Meal $meal): View
    {
        return view('meals.show', compact('meal'));
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function edit(Meal $meal): View
    {
        $allergens = Allergen::orderBy('name')->get();

        return view('meals.edit', compact('meal', 'allergens'));
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function update(MealRequest $request, Meal $meal): RedirectResponse
    {
        $validated = $request->validated();
        $meal->update($validated);

        // Sync allergens
        $allergens = isset($validated['allergens']) && is_array($validated['allergens']) ? $validated['allergens'] : [];
        $meal->allergens()->sync($allergens);

        // Handle ingredients - create new ones and sync
        if (isset($validated['ingredients']) && is_array($validated['ingredients'])) {
            $ingredientIds = [];
            foreach ($validated['ingredients'] as $ingredientName) {
                $ingredient = Ingredient::firstOrCreate(['name' => $ingredientName]);
                $ingredientIds[] = $ingredient->id;
            }
            $meal->ingredients()->sync($ingredientIds);
        } else {
            $meal->ingredients()->sync([]);
        }

        return redirect()->route('meals.index')
            ->with('success', 'Jídlo bylo úspěšně aktualizováno.');
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function destroy(Meal $meal): RedirectResponse
    {
        $meal->delete();

        return redirect()->route('meals.index')
            ->with('success', 'Jídlo bylo úspěšně smazáno.');
    }
}
