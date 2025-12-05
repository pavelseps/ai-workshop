<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meal;
use App\Models\Allergen;
use App\Models\Ingredient;
use App\Http\Requests\MealCreateOrUpdateRequest;
use App\Services\RendezesService;
use App\Services\QueryFilterService;
use App\DTO\FilterDefinition;
use Illuminate\Http\Request;

class MealController extends Controller
{
    protected RendezesService $rendezesService;
    protected QueryFilterService $queryFilterService;

    public function __construct(RendezesService $rendezesService, QueryFilterService $queryFilterService)
    {
        $this->rendezesService = $rendezesService;
        $this->queryFilterService = $queryFilterService;
    }

    public function index(Request $request)
    {
        $rendezesiParameterek = $this->rendezesService->getRendezesiParameterek(
            $request,
            ['name', 'price', 'created_at'],
            'name',
            'novekvo'
        );

        $query = Meal::query();
        $query = $this->queryFilterService->applyFilters($query, $request, [
            FilterDefinition::globalLike(['name', 'description'], 'q'),
            FilterDefinition::like('name', 'name'),
            FilterDefinition::like('description', 'description'),
            FilterDefinition::range('price', 'price_from', 'price_to'),
        ]);

        $query = $this->rendezesService->rendezesAlkalmazasa($query, $rendezesiParameterek['rendezes_szerint'], $rendezesiParameterek['rendezes_sorrend']);
        $meals = $query->get();

        return view('meals.index', [
            'meals' => $meals,
            'rendezesszerint' => $rendezesiParameterek['rendezes_szerint'],
            'rendezesSorrend' => $rendezesiParameterek['rendezes_sorrend'],
            'szurok' => $request->only(['name', 'description', 'price_from', 'price_to']),
        ]);
    }

    public function create()
    {
        $allergens = Allergen::all();
        return view('meals.create', compact('allergens'));
    }

    public function store(MealCreateOrUpdateRequest $request)
    {
        $validated = $request->validated();

        $allergenIds = $request->input('allergens', []);
        $ingredientIds = $request->input('ingredients', []);
        $meal = Meal::create($validated);
        $meal->allergens()->sync($allergenIds);
        $meal->ingredients()->sync($ingredientIds);

        return redirect()->route('meals.index')
            ->with('success', 'Jídlo bylo úspěšně vytvořeno.');
    }

    public function show(Meal $meal)
    {
        $meal->load(['ingredients']);
        return view('meals.show', compact('meal'));
    }

    public function edit(Meal $meal)
    {
        $allergens = Allergen::all();
        $meal->load(['allergens', 'ingredients']);
        return view('meals.edit', compact('meal', 'allergens'));
    }

    public function update(MealCreateOrUpdateRequest $request, Meal $meal)
    {
        $validated = $request->validated();

        $allergenIds = $request->input('allergens', []);
        $ingredientIds = $request->input('ingredients', []);
        $meal->update($validated);
        $meal->allergens()->sync($allergenIds);
        $meal->ingredients()->sync($ingredientIds);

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


