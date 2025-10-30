<?php

namespace App\Http\Controllers;

use App\Http\Requests\MenuRequest;
use App\Models\Canteen;
use App\Models\Meal;
use App\Models\Menu;
use App\Services\RendezesService;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    protected RendezesService $rendezesService;

    public function __construct(RendezesService $rendezesService)
    {
        $this->rendezesService = $rendezesService;
    }

    public function index(Request $request)
    {
        $rendezesiParameterek = $this->rendezesService->getRendezesiParameterek(
            $request,
            ['date', 'created_at'],
            'date',
            'csokkeno'
        );

        $query = Menu::with(['canteen', 'meal']);

        // filter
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

        $query = $this->rendezesService->rendezesAlkalmazasa($query, $rendezesiParameterek['rendezes_szerint'], $rendezesiParameterek['rendezes_sorrend']);
        $menus = $query->get();

        return view('menus.index', [
            'menus' => $menus,
            'rendezesszerint' => $rendezesiParameterek['rendezes_szerint'],
            'rendezesSorrend' => $rendezesiParameterek['rendezes_sorrend'],
            'szurok' => $request->only(['canteen_id', 'meal_id', 'date_from', 'date_to']),
        ]);
    }

    public function create()
    {
        $canteens = Canteen::all();
        $meals = Meal::all();

        return view('menus.create', compact('canteens', 'meals'));
    }

    public function store(MenuRequest $request)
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

    public function update(MenuRequest $request, Menu $menu)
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
