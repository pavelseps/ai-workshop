<?php

namespace App\Http\Controllers;

use App\Http\Requests\MealRequest;
use App\Models\Meal;
use App\Services\FilterService;
use App\Services\RendezesService;
use Illuminate\Http\Request;

class MealController extends Controller
{
    protected RendezesService $rendezesService;

    protected FilterService $filterService;

    public function __construct(RendezesService $rendezesService, FilterService $filterService)
    {
        $this->rendezesService = $rendezesService;
        $this->filterService = $filterService;
    }

    public function index(Request $request)
    {
        $rendezesiParameterek = $this->rendezesService->getRendezesiParameterek(
            $request,
            ['name', 'price', 'created_at'],
            'name',
            'novekvo'
        );

        $query = $this->filterService->apply(
            Meal::query(),
            $request,
            Meal::class
        );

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
        return view('meals.create');
    }

    public function store(MealRequest $request)
    {
        Meal::create($request->validated());

        return redirect()->route('meals.index')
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

    public function update(MealRequest $request, Meal $meal)
    {
        $meal->update($request->validated());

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
