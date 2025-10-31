<?php

namespace App\Http\Controllers;

use App\Http\Requests\CanteenRequest;
use App\Models\Canteen;
use App\Services\FilterService;
use App\Services\Sorting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CanteenController extends Controller
{
    protected FilterService $filterService;

    /** @phpstan-ignore shipmonk.deadMethod */
    public function __construct(FilterService $filterService)
    {
        $this->filterService = $filterService;
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function index(Request $request): View
    {
        $query = $this->filterService->apply(
            Canteen::query(),
            $request,
            Canteen::class
        );

        $sortConfig = Sorting::apply($query, $request, Canteen::class);
        $canteens = $query->get();

        return view('canteens.index', [
            'canteens' => $canteens,
            'sortBy' => $sortConfig->getSortBy(),
            'sortDirection' => $sortConfig->getSortDirection(),
            'filters' => $request->only(['name', 'location', 'description']),
        ]);
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function create(): View
    {
        return view('canteens.create');
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function store(CanteenRequest $request): RedirectResponse
    {
        Canteen::create($request->validated());

        return redirect()->route('canteens.index')
            ->with('success', 'Jídelna byla úspěšně vytvořena.');
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function show(Canteen $canteen): View
    {
        return view('canteens.show', compact('canteen'));
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function edit(Canteen $canteen): View
    {
        return view('canteens.edit', compact('canteen'));
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function update(CanteenRequest $request, Canteen $canteen): RedirectResponse
    {
        $canteen->update($request->validated());

        return redirect()->route('canteens.index')
            ->with('success', 'Jídelna byla úspěšně aktualizována.');
    }

    /** @phpstan-ignore shipmonk.deadMethod */
    public function destroy(Canteen $canteen): RedirectResponse
    {
        $canteen->delete();

        return redirect()->route('canteens.index')
            ->with('success', 'Jídelna byla úspěšně smazána.');
    }
}
