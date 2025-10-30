<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $monthParam = (string) request()->query('month', Carbon::today()->format('Y-m'));
        $currentMonth = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
        $start = (clone $currentMonth)->startOfWeek(Carbon::MONDAY);
        $end = (clone $currentMonth)->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $menusForRange = Menu::with(['meal', 'canteen'])
            ->whereDate('date', '>=', $start)
            ->whereDate('date', '<=', $end)
            ->orderBy('date')
            ->orderBy('canteen_id')
            ->orderBy('meal_id')
            ->get()
            ->groupBy(function ($m) {
                return Carbon::parse($m->date)->toDateString();
            });

        $days = [];
        $cursor = (clone $start);
        while ($cursor <= $end) {
            $dateStr = $cursor->toDateString();
            $days[] = [
                'date' => (clone $cursor),
                'inMonth' => $cursor->month === $currentMonth->month,
                'menus' => $menusForRange->get($dateStr, collect()),
            ];
            $cursor->addDay();
        }

        $weeks = array_chunk($days, 7);

        $prevMonth = (clone $currentMonth)->subMonth()->format('Y-m');
        $nextMonth = (clone $currentMonth)->addMonth()->format('Y-m');

        return view('home.calendar', [
            'currentMonth' => $currentMonth,
            'weeks' => $weeks,
            'prevMonth' => $prevMonth,
            'nextMonth' => $nextMonth,
            'today' => Carbon::today(),
        ]);
    }

    public function today()
    {
        $today = Carbon::today();
        $menusToday = Menu::with(['meal', 'canteen'])
            ->whereDate('date', $today)
            ->orderBy('canteen_id')
            ->orderBy('meal_id')
            ->get();

        $canteens = $menusToday->pluck('canteen')->unique('id')->values();
        $activeCanteenId = (int) request()->query('canteen_id', optional($canteens->first())->id);

        return view('home.today', [
            'date' => $today,
            'menus' => $menusToday,
            'canteens' => $canteens,
            'activeCanteenId' => $activeCanteenId,
        ]);
    }
}


