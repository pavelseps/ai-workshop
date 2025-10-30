<?php

namespace App\Http\Controllers;

use App\Http\Requests\CanteenRequest;
use App\Models\Canteen;
use App\Services\RendezesService;
use Illuminate\Http\Request;

class CanteenController extends Controller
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
            ['name', 'location', 'created_at'],
            'name',
            'novekvo'
        );

        $query = Canteen::query();

        // filter
        if ($request->filled('name')) {
            $query->where('name', 'like', '%'.$request->input('name').'%');
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%'.$request->input('location').'%');
        }

        if ($request->filled('description')) {
            $query->where('description', 'like', '%'.$request->input('description').'%');
        }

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

    public function store(CanteenRequest $request)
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

    public function update(CanteenRequest $request, Canteen $canteen)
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
