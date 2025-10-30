<?php

namespace App\Http\Controllers;

use App\Http\Requests\MenuRequest;
use App\Models\Canteen;
use App\Models\Meal;
use App\Models\Menu;
use App\Services\FilterService;
use App\Services\Sorting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    protected FilterService $filterService;

    public function __construct(FilterService $filterService)
    {
        $this->filterService = $filterService;
    }

    public function index(Request $request): View
    {
        $query = $this->filterService->apply(
            Menu::with(['canteen', 'meal']),
            $request,
            Menu::class
        );

        $sortConfig = Sorting::apply($query, $request, Menu::class);
        $menus = $query->get();

        return view('menus.index', [
            'menus' => $menus,
            'sortBy' => $sortConfig->getSortBy(),
            'sortDirection' => $sortConfig->getSortDirection(),
            'filters' => $request->only(['canteen_id', 'meal_id', 'date_from', 'date_to']),
        ]);
    }

    public function create(): View
    {
        $canteens = Canteen::all();
        $meals = Meal::all();

        return view('menus.create', compact('canteens', 'meals'));
    }

    public function store(MenuRequest $request): RedirectResponse
    {
        Menu::create($request->validated());

        return redirect()->route('menus.index')
            ->with('success', 'Jídelníček byl úspěšně vytvořen.');
    }

    public function show(Menu $menu): View
    {
        $menu->load(['canteen', 'meal']);

        return view('menus.show', compact('menu'));
    }

    public function edit(Menu $menu): View
    {
        $canteens = Canteen::all();
        $meals = Meal::all();

        return view('menus.edit', compact('menu', 'canteens', 'meals'));
    }

    public function update(MenuRequest $request, Menu $menu): RedirectResponse
    {
        $menu->update($request->validated());

        return redirect()->route('menus.index')
            ->with('success', 'Jídelníček byl úspěšně aktualizován.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete();

        return redirect()->route('menus.index')
            ->with('success', 'Jídelníček byl úspěšně smazán.');
    }
}
