<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Http\Requests\IngredientCreateOrUpdateRequest;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function search(Request $request)
    {
        $q = (string) $request->query('q', '');
        $query = Ingredient::query();
        if ($q !== '') {
            $query->where('name', 'like', "%$q%");
        }
        $items = $query->orderBy('name')->limit(20)->get(['id', 'name', 'note']);
        return response()->json($items);
    }

    public function index()
    {
        $ingredients = Ingredient::orderBy('created_at', 'desc')->get();

        return view('ingredients.index', compact('ingredients'));
    }

    public function create()
    {
        return view('ingredients.create');
    }

    public function store(IngredientCreateOrUpdateRequest $request)
    {
        $validated = $request->validated();

        Ingredient::create($validated);

        return redirect()->route('ingredients.index')
            ->with('success', 'Ingredience byla úspěšně vytvořena.');
    }

    public function show(Ingredient $ingredient)
    {
        return view('ingredients.show', compact('ingredient'));
    }

    public function edit(Ingredient $ingredient)
    {
        return view('ingredients.edit', compact('ingredient'));
    }

    public function update(IngredientCreateOrUpdateRequest $request, Ingredient $ingredient)
    {
        $validated = $request->validated();

        $ingredient->update($validated);

        return redirect()->route('ingredients.index')
            ->with('success', 'Ingredience byla úspěšně aktualizována.');
    }

    public function destroy(Ingredient $ingredient)
    {
        $ingredient->delete();

        return redirect()->route('ingredients.index')
            ->with('success', 'Ingredience byla úspěšně smazána.');
    }
}


