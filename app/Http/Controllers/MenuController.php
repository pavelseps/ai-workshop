<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Models\Canteen;
use App\Models\Meal;
use App\Models\Menu;
use App\Services\SortingService;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function __construct(
        protected SortingService $sortingService
    ) {}

    public function index(Request $request)
    {
        $sortingParams = $this->sortingService->getSortingParameters(
            $request,
            ['date', 'created_at'],
            'date',
            'desc'
        );

        $query = Menu::with(['canteen', 'meal']);

        $this->applyFilters($query, $request);

        $query = $this->sortingService->applySorting(
            $query,
            $sortingParams['sort_by'],
            $sortingParams['sort_order']
        );

        return view('menus.index', [
            'menus' => $query->get(),
            'sortBy' => $sortingParams['sort_by'],
            'sortOrder' => $sortingParams['sort_order'],
            'filters' => $request->only(['canteen_id', 'meal_id', 'date_from', 'date_to']),
        ]);
    }

    public function create()
    {
        return view('menus.create', [
            'canteens' => Canteen::all(),
            'meals' => Meal::all(),
        ]);
    }

    public function store(StoreMenuRequest $request)
    {
        Menu::create($request->validated());

        return redirect()
            ->route('menus.index')
            ->with('success', 'Jídelníček byl úspěšně vytvořen.');
    }

    public function show(Menu $menu)
    {
        $menu->load(['canteen', 'meal']);

        return view('menus.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        return view('menus.edit', [
            'menu' => $menu,
            'canteens' => Canteen::all(),
            'meals' => Meal::all(),
        ]);
    }

    public function update(UpdateMenuRequest $request, Menu $menu)
    {
        $menu->update($request->validated());

        return redirect()
            ->route('menus.index')
            ->with('success', 'Jídelníček byl úspěšně aktualizován.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()
            ->route('menus.index')
            ->with('success', 'Jídelníček byl úspěšně smazán.');
    }

    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('canteen_id')) {
            $query->where('canteen_id', $request->input('canteen_id'));
        }

        if ($request->filled('meal_id')) {
            $query->where('meal_id', $request->input('meal_id'));
        }

        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->input('date_to'));
        }
    }
}
