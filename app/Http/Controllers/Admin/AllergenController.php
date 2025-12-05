<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Allergen;
use App\Http\Requests\AllergenCreateOrUpdateRequest;
use App\Services\RendezesService;
use App\Services\QueryFilterService;
use App\DTO\FilterDefinition;
use Illuminate\Http\Request;

class AllergenController extends Controller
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
            ['number', 'created_at'],
            'number',
            'novekvo'
        );

        $query = Allergen::query();
        $query = $this->queryFilterService->applyFilters($query, $request, [
            FilterDefinition::globalLike(['number', 'description'], 'q'),
            FilterDefinition::like('number', 'number'),
            FilterDefinition::like('description', 'description'),
        ]);

        $query = $this->rendezesService->rendezesAlkalmazasa($query, $rendezesiParameterek['rendezes_szerint'], $rendezesiParameterek['rendezes_sorrend']);
        $allergens = $query->get();

        return view('allergens.index', [
            'allergens' => $allergens,
            'rendezesszerint' => $rendezesiParameterek['rendezes_szerint'],
            'rendezesSorrend' => $rendezesiParameterek['rendezes_sorrend'],
            'szurok' => $request->only(['number', 'description']),
        ]);
    }

    public function create()
    {
        return view('allergens.create');
    }

    public function store(AllergenCreateOrUpdateRequest $request)
    {
        $validated = $request->validated();

        Allergen::create($validated);

        return redirect()->route('allergens.index')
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

    public function update(AllergenCreateOrUpdateRequest $request, Allergen $allergen)
    {
        $validated = $request->validated();

        $allergen->update($validated);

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


