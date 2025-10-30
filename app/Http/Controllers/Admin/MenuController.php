<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Canteen;
use App\Models\Meal;
use App\Http\Requests\MenuCreateOrUpdateRequest;
use App\Services\RendezesService;
use App\Services\QueryFilterService;
use App\DTO\FilterDefinition;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    protected RendezesService $rendezesService;
    protected QueryFilterService $queryFilterService;

    public function __construct(RendezesService $rendezesService, QueryFilterService $queryFilterService)
    {
        $this->rendezesService = $rendezesService;
        $this->queryFilterService = $queryFilterService;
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
        $query = $this->queryFilterService->applyFilters($query, $request, [
            FilterDefinition::globalLike(['canteen.name', 'canteen.location', 'meal.name'], 'q'),
            FilterDefinition::equals('canteen_id', 'canteen_id'),
            FilterDefinition::equals('meal_id', 'meal_id'),
            FilterDefinition::dateRange('date', 'date_from', 'date_to'),
        ]);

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

    public function store(MenuCreateOrUpdateRequest $request)
    {
        $validated = $request->validated();

        Menu::create($validated);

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

    public function update(MenuCreateOrUpdateRequest $request, Menu $menu)
    {
        $validated = $request->validated();

        $menu->update($validated);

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


