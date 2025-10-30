<?php

namespace App\Http\Controllers;

use App\Http\Requests\MealRequest;
use App\Models\Meal;
use App\Services\FilterService;
use App\Services\Sorting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MealController extends Controller
{
    protected FilterService $filterService;

    public function __construct(FilterService $filterService)
    {
        $this->filterService = $filterService;
    }

    public function index(Request $request): View
    {
        $query = $this->filterService->apply(
            Meal::query(),
            $request,
            Meal::class
        );

        $sortConfig = Sorting::apply($query, $request, Meal::class);
        $meals = $query->get();

        return view('meals.index', [
            'meals' => $meals,
            'sortBy' => $sortConfig->getSortBy(),
            'sortDirection' => $sortConfig->getSortDirection(),
            'filters' => $request->only(['name', 'description', 'price_from', 'price_to']),
        ]);
    }

    public function create(): View
    {
        return view('meals.create');
    }

    public function store(MealRequest $request): RedirectResponse
    {
        Meal::create($request->validated());

        return redirect()->route('meals.index')
            ->with('success', 'Jídlo bylo úspěšně vytvořeno.');
    }

    public function show(Meal $meal): View
    {
        return view('meals.show', compact('meal'));
    }

    public function edit(Meal $meal): View
    {
        return view('meals.edit', compact('meal'));
    }

    public function update(MealRequest $request, Meal $meal): RedirectResponse
    {
        $meal->update($request->validated());

        return redirect()->route('meals.index')
            ->with('success', 'Jídlo bylo úspěšně aktualizováno.');
    }

    public function destroy(Meal $meal): RedirectResponse
    {
        $meal->delete();

        return redirect()->route('meals.index')
            ->with('success', 'Jídlo bylo úspěšně smazáno.');
    }
}
