<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMealRequest;
use App\Http\Requests\UpdateMealRequest;
use App\Models\Meal;
use App\Services\RendezesService;
use Illuminate\Http\Request;

class MealController extends Controller
{
    public function __construct(
        protected RendezesService $sortingService
    ) {}

    public function index(Request $request)
    {
        $sortingParams = $this->sortingService->getRendezesiParameterek(
            $request,
            ['name', 'price', 'created_at'],
            'name',
            'novekvo'
        );

        $query = Meal::query();

        $this->applyFilters($query, $request);

        $query = $this->sortingService->rendezesAlkalmazasa(
            $query,
            $sortingParams['rendezes_szerint'],
            $sortingParams['rendezes_sorrend']
        );

        return view('meals.index', [
            'meals' => $query->get(),
            'rendezesszerint' => $sortingParams['rendezes_szerint'],
            'rendezesSorrend' => $sortingParams['rendezes_sorrend'],
            'szurok' => $request->only(['name', 'description', 'price_from', 'price_to']),
        ]);
    }

    public function create()
    {
        return view('meals.create');
    }

    public function store(StoreMealRequest $request)
    {
        Meal::create($request->validated());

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
        return view('meals.edit', compact('meal'));
    }

    public function update(UpdateMealRequest $request, Meal $meal)
    {
        $meal->update($request->validated());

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

    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }

        if ($request->filled('description')) {
            $query->where('description', 'like', '%' . $request->input('description') . '%');
        }

        if ($request->filled('price_from')) {
            $query->where('price', '>=', $request->input('price_from'));
        }

        if ($request->filled('price_to')) {
            $query->where('price', '<=', $request->input('price_to'));
        }
    }
}
