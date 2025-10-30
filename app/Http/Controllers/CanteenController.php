<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCanteenRequest;
use App\Http\Requests\UpdateCanteenRequest;
use App\Models\Canteen;
use App\Services\RendezesService;
use Illuminate\Http\Request;

class CanteenController extends Controller
{
    public function __construct(
        protected RendezesService $sortingService
    ) {}

    public function index(Request $request)
    {
        $sortingParams = $this->sortingService->getRendezesiParameterek(
            $request,
            ['name', 'location', 'created_at'],
            'name',
            'novekvo'
        );

        $query = Canteen::query();

        $this->applyFilters($query, $request);

        $query = $this->sortingService->rendezesAlkalmazasa(
            $query,
            $sortingParams['rendezes_szerint'],
            $sortingParams['rendezes_sorrend']
        );

        return view('canteens.index', [
            'canteens' => $query->get(),
            'rendezesszerint' => $sortingParams['rendezes_szerint'],
            'rendezesSorrend' => $sortingParams['rendezes_sorrend'],
            'szurok' => $request->only(['name', 'location', 'description']),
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
