<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCanteenRequest;
use App\Http\Requests\UpdateCanteenRequest;
use App\Models\Canteen;
use App\Services\SortingService;
use Illuminate\Http\Request;

class CanteenController extends Controller
{
    public function __construct(
        protected SortingService $sortingService
    ) {}

    public function index(Request $request)
    {
        $sortingParams = $this->sortingService->getSortingParameters(
            $request,
            ['name', 'location', 'created_at'],
            'name',
            'asc'
        );

        $query = Canteen::query();

        $this->applyFilters($query, $request);

        $query = $this->sortingService->applySorting(
            $query,
            $sortingParams['sort_by'],
            $sortingParams['sort_order']
        );

        return view('canteens.index', [
            'canteens' => $query->get(),
            'sortBy' => $sortingParams['sort_by'],
            'sortOrder' => $sortingParams['sort_order'],
            'filters' => $request->only(['name', 'location', 'description']),
        ]);
    }

    public function create()
    {
        return view('canteens.create');
    }

    public function store(StoreCanteenRequest $request)
    {
        Canteen::create($request->validated());

        return redirect()
            ->route('canteens.index')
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

        return redirect()
            ->route('canteens.index')
            ->with('success', 'Jídelna byla úspěšně aktualizována.');
    }

    public function destroy(Canteen $canteen)
    {
        $canteen->delete();

        return redirect()
            ->route('canteens.index')
            ->with('success', 'Jídelna byla úspěšně smazána.');
    }

    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->input('location') . '%');
        }

        if ($request->filled('description')) {
            $query->where('description', 'like', '%' . $request->input('description') . '%');
        }
    }
}
