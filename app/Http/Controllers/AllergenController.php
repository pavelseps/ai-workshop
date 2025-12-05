<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAllergenRequest;
use App\Http\Requests\UpdateAllergenRequest;
use App\Models\Allergen;
use App\Services\FilterService;
use App\Services\SortingService;
use Illuminate\Http\Request;

class AllergenController extends Controller
{
    public function __construct(
        protected SortingService $sortingService,
        protected FilterService $filterService
    ) {}

    public function index(Request $request)
    {
        $sortingParams = $this->sortingService->getSortingParameters(
            $request,
            ['name', 'created_at'],
            'name',
            'asc'
        );

        $query = Allergen::query();

        $query = $this->filterService->applyTextFilters(
            $query,
            $request,
            ['name', 'description']
        );

        $query = $this->sortingService->applySorting(
            $query,
            $sortingParams['sort_by'],
            $sortingParams['sort_order']
        );

        return view('allergens.index', [
            'allergens' => $query->get(),
            'sortBy' => $sortingParams['sort_by'],
            'sortOrder' => $sortingParams['sort_order'],
            'filters' => $request->only(['name', 'description']),
        ]);
    }

    public function create()
    {
        return view('allergens.create');
    }

    public function store(StoreAllergenRequest $request)
    {
        Allergen::create($request->validated());

        return redirect()
            ->route('allergens.index')
            ->with('success', 'Alergen byl úspěšně vytvořen.');
    }

    public function show(Allergen $allergen)
    {
        return view('allergens.show', compact('allergen'));
    }

    public function edit(Allergen $allergen)
    {
        return view('allergens.edit', compact('allergen'));
    }

    public function update(UpdateAllergenRequest $request, Allergen $allergen)
    {
        $allergen->update($request->validated());

        return redirect()
            ->route('allergens.index')
            ->with('success', 'Alergen byl úspěšně aktualizován.');
    }

    public function destroy(Allergen $allergen)
    {
        $allergen->delete();

        return redirect()
            ->route('allergens.index')
            ->with('success', 'Alergen byl úspěšně smazán.');
    }
}
