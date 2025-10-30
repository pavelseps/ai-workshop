<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCanteenRequest;
use App\Http\Requests\UpdateCanteenRequest;
use App\Models\Canteen;
use App\Services\SortingService;
use App\Services\FilterService;
use Illuminate\Http\Request;

class CanteenController extends Controller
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
            ['name', 'location', 'created_at'],
            'name',
            'asc'
        );

        $query = Canteen::query();

        // Define filter configuration
        $filterConfig = [
            'name' => ['type' => 'like'],
            'location' => ['type' => 'like'],
            'description' => ['type' => 'like'],
        ];

        // Apply filters using FilterService
        $query = $this->filterService->applyFilters($query, $request, $filterConfig);

        $query = $this->sortingService->applySorting($query, $sortingParameters['sort_by'], $sortingParameters['sort_direction']);
        $canteens = $query->get();

        return view('canteens.index', [
            'canteens' => $canteens,
            'sortBy' => $sortingParameters['sort_by'],
            'sortDirection' => $sortingParameters['sort_direction'],
            'filters' => $this->filterService->getActiveFilters($request, $filterConfig),
        ]);
    }

    public function create()
    {
        return view('canteens.create');
    }

    public function store(StoreCanteenRequest $request)
    {
        Canteen::create($request->validated());

        return redirect()->route('canteens.index')
            ->with('success', 'Jídelna byla úspěšně vytvořena.');
    }

    public function show(Canteen $canteen)
    {
        return view('canteens.show', compact('canteen'));
    }

    public function edit(Canteen $canteen)
    {
        return view('canteens.edit', compact('canteen'));
    }

    public function update(UpdateCanteenRequest $request, Canteen $canteen)
    {
        $canteen->update($request->validated());

        return redirect()->route('canteens.index')
            ->with('success', 'Jídelna byla úspěšně aktualizována.');
    }

    public function destroy(Canteen $canteen)
    {
        $canteen->delete();

        return redirect()->route('canteens.index')
            ->with('success', 'Jídelna byla úspěšně smazána.');
    }
}
