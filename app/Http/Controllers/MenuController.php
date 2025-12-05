<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Models\Menu;
use App\Models\Canteen;
use App\Models\Meal;
use App\Services\SortingService;
use App\Services\FilterService;
use Illuminate\Http\Request;

class MenuController extends Controller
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
            ['date', 'created_at'],
            'date',
            'desc'
        );

        $query = Menu::with(['canteen', 'meal']);

        // Define filter configuration
        $filterConfig = [
            'canteen_id' => ['type' => 'equals'],
            'meal_id' => ['type' => 'equals'],
            'date_from' => ['type' => 'greater_than_or_equal', 'column' => 'date'],
            'date_to' => ['type' => 'less_than_or_equal', 'column' => 'date'],
        ];

        // Apply filters using FilterService
        $query = $this->filterService->applyFilters($query, $request, $filterConfig);

        $query = $this->sortingService->applySorting($query, $sortingParameters['sort_by'], $sortingParameters['sort_direction']);
        $menus = $query->get();

        return view('menus.index', [
            'menus' => $menus,
            'sortBy' => $sortingParameters['sort_by'],
            'sortDirection' => $sortingParameters['sort_direction'],
            'filters' => $this->filterService->getActiveFilters($request, $filterConfig),
        ]);
    }

    public function create()
    {
        $canteens = Canteen::all();
        $meals = Meal::all();
        return view('menus.create', compact('canteens', 'meals'));
    }

    public function store(StoreMenuRequest $request)
    {
        Menu::create($request->validated());

        return redirect()->route('menus.index')
            ->with('success', 'Jídelníček byl úspěšně vytvořen.');
    }

    public function show(Menu $menu)
    {
        $menu->load(['canteen', 'meal']);
        return view('menus.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        $canteens = Canteen::all();
        $meals = Meal::all();
        return view('menus.edit', compact('menu', 'canteens', 'meals'));
    }

    public function update(UpdateMenuRequest $request, Menu $menu)
    {
        $menu->update($request->validated());

        return redirect()->route('menus.index')
            ->with('success', 'Jídelníček byl úspěšně aktualizován.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('menus.index')
            ->with('success', 'Jídelníček byl úspěšně smazán.');
    }
}
