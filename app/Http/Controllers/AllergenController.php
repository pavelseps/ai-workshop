<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAllergenRequest;
use App\Http\Requests\UpdateAllergenRequest;
use App\Models\Allergen;
use App\Services\SortingService;
use App\Services\FilterService;
use Illuminate\Http\Request;

class AllergenController extends Controller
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
            ['name', 'code', 'created_at'],
            'name',
            'asc'
        );

        $query = Allergen::query();

        // Define filter configuration
        $filterConfig = [
            'name' => ['type' => 'like'],
            'code' => ['type' => 'like'],
            'description' => ['type' => 'like'],
        ];

        // Apply filters using FilterService
        $query = $this->filterService->applyFilters($query, $request, $filterConfig);

        $query = $this->sortingService->applySorting($query, $sortingParameters['sort_by'], $sortingParameters['sort_direction']);
        $allergens = $query->get();

        return view('allergens.index', [
            'allergens' => $allergens,
            'sortBy' => $sortingParameters['sort_by'],
            'sortDirection' => $sortingParameters['sort_direction'],
            'filters' => $this->filterService->getActiveFilters($request, $filterConfig),
        ]);
    }

    public function create()
    {
        return view('allergens.create');
    }

    public function store(StoreAllergenRequest $request)
    {
        Allergen::create($request->validated());

        return redirect()->route('allergens.index')
            ->with('success', 'Alergen byl úspěšně vytvořen.');
    }

    public function show(Allergen $allergen)
    {
        $allergen->load('meals');
        return view('allergens.show', compact('allergen'));
    }

    public function edit(Allergen $allergen)
    {
        return view('allergens.edit', compact('allergen'));
    }

    public function update(UpdateAllergenRequest $request, Allergen $allergen)
    {
        $allergen->update($request->validated());

        return redirect()->route('allergens.index')
            ->with('success', 'Alergen byl úspěšně aktualizován.');
    }

    public function destroy(Allergen $allergen)
    {
        $allergen->delete();

        return redirect()->route('allergens.index')
            ->with('success', 'Alergen byl úspěšně smazán.');
    }
}

