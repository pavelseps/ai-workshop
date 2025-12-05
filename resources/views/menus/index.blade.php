@extends('layouts.app')

@section('title', __('pages/menus.title'))

@section('content')
<div>
    <h1 class="text-2xl font-semibold mb-1">{{ __('pages/menus.title') }}</h1>
    <p class="text-[#706f6c] mb-4">{{ __('pages/menus.subtitle') }}</p>
    <a href="{{ route('menus.create') }}" class="inline-block px-4 py-2 bg-orange-600 text-white rounded-sm text-sm hover:bg-orange-700 transition-colors">{{ __('pages/menus.create_button') }}</a>

    <form method="GET" action="{{ route('menus.index') }}" class="mt-4">
        <div class="mb-3">
            <label class="block text-sm font-medium mb-1">{{ __('common.labels.search_all_columns') }}</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('common.labels.search_placeholder') }}" class="w-full max-w-lg border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.nav.canteens') }} ({{ __('common.labels.id') }}):</label>
                <input type="number" name="canteen_id" value="{{ request('canteen_id') }}" placeholder="{{ __('common.labels.id') }} {{ __('common.nav.canteens') }}" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.nav.meals') }} ({{ __('common.labels.id') }}):</label>
                <input type="number" name="meal_id" value="{{ request('meal_id') }}" placeholder="{{ __('common.labels.id') }} {{ __('common.nav.meals') }}" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.labels.date') }} {{ __('common.labels.from') }}:</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.labels.date') }} {{ __('common.labels.to') }}:</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>
        </div>
        <div class="mt-3 flex gap-2">
            <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-sm text-sm hover:bg-orange-700 transition-colors">{{ __('common.actions.filter') }}</button>
            <a href="{{ route('menus.index') }}" class="px-4 py-2 border border-[#e3e3e0] rounded-sm text-sm hover:bg-[#f5f5f4]">{{ __('common.actions.reset') }}</a>
        </div>
    </form>

    @if($menus->isEmpty())
        <p class="mt-6 text-[#706f6c]">{{ __('common.empty.menus') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-[#e3e3e0] bg-white">
            <table class="min-w-full w-full table-auto text-sm">
                <thead class="bg-orange-600 text-white">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium">
                            <a href="{{ route('menus.index', ['rendezes_szerint' => 'date', 'rendezes_sorrend' => $rendezesszerint === 'date' && $rendezesSorrend === 'novekvo' ? 'csokkeno' : 'novekvo']) }}" class="underline">
                                {{ __('common.labels.date') }}
                                @if($rendezesszerint === 'date')
                                    @if($rendezesSorrend === 'novekvo')
                                        ↑
                                    @else
                                        ↓
                                    @endif
                                @endif
                            </a>
                        </th>
                        <th class="text-left px-4 py-3 font-medium">{{ __('common.nav.canteens') }}</th>
                        <th class="text-left px-4 py-3 font-medium">{{ __('common.nav.meals') }}</th>
                        <th class="text-left px-4 py-3 font-medium">{{ __('common.labels.price') }}</th>
                        <th class="text-left px-4 py-3 font-medium">{{ __('common.labels.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @foreach($menus as $menu)
                        <tr class="hover:bg-[#f9fafb] align-top">
                            <td class="px-4 py-3">
                                {{ $menu->date->format('d.m.Y') }}<br>
                                <span class="text-[#706f6c]">{{ $menu->date->locale('cs')->isoFormat('dddd') }}</span>
                            </td>
                            <td class="px-4 py-3">
                                {{ $menu->canteen->name }}
                                @if($menu->canteen->location)
                                    <br>
                                    <span class="text-[#706f6c]">{{ $menu->canteen->location }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $menu->meal->name }}</td>
                            <td class="px-4 py-3">
                                @if($menu->meal->price)
                                    {{ number_format($menu->meal->price, 2, ',', ' ') }} Kč
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('menus.show', $menu) }}" class="px-3 py-1 border border-[#e3e3e0] rounded-sm hover:bg-[#f5f5f4]">{{ __('common.actions.detail') }}</a>
                                    <a href="{{ route('menus.edit', $menu) }}" class="px-3 py-1 border border-[#e3e3e0] rounded-sm hover:bg-[#f5f5f4]">{{ __('common.actions.edit') }}</a>
                                    <form action="{{ route('menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('{{ __('common.confirm.delete_menu') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded-sm hover:bg-red-700">{{ __('common.actions.delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
