<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Canteen;
use App\Http\Requests\CanteenCreateOrUpdateRequest;
use App\Services\RendezesService;
use App\Services\QueryFilterService;
use App\DTO\FilterDefinition;
use Illuminate\Http\Request;

class CanteenController extends Controller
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
            ['name', 'location', 'created_at'],
            'name',
            'novekvo'
        );

        $query = Canteen::query();
        $query = $this->queryFilterService->applyFilters($query, $request, [
            FilterDefinition::globalLike(['name', 'location', 'description'], 'q'),
            FilterDefinition::like('name', 'name'),
            FilterDefinition::like('location', 'location'),
            FilterDefinition::like('description', 'description'),
        ]);

        $query = $this->rendezesService->rendezesAlkalmazasa($query, $rendezesiParameterek['rendezes_szerint'], $rendezesiParameterek['rendezes_sorrend']);
        $canteens = $query->get();

        return view('canteens.index', [
            'canteens' => $canteens,
            'rendezesszerint' => $rendezesiParameterek['rendezes_szerint'],
            'rendezesSorrend' => $rendezesiParameterek['rendezes_sorrend'],
            'szurok' => $request->only(['name', 'location', 'description']),
        ]);
    }

    public function create()
    {
        return view('canteens.create');
    }

    public function store(CanteenCreateOrUpdateRequest $request)
    {
        $validated = $request->validated();

        Canteen::create($validated);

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

    public function update(CanteenCreateOrUpdateRequest $request, Canteen $canteen)
    {
        $validated = $request->validated();

        $canteen->update($validated);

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


