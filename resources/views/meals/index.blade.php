@extends('layouts.app')

@section('title', __('pages/meals.title'))

@section('content')
<div>
    <h1 class="text-2xl font-semibold mb-1">{{ __('pages/meals.title') }}</h1>
    <p class="text-[#706f6c] mb-4">{{ __('pages/meals.subtitle') }}</p>
    <a href="{{ route('meals.create') }}" class="inline-block px-4 py-2 bg-orange-600 text-white rounded-sm text-sm hover:bg-orange-700 transition-colors">{{ __('pages/meals.create_button') }}</a>

    <form method="GET" action="{{ route('meals.index') }}" class="mt-4">
        <div class="mb-3">
            <label class="block text-sm font-medium mb-1">{{ __('common.labels.search_all_columns') }}</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('common.labels.search_placeholder') }}" class="w-full max-w-lg border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.labels.name') }}:</label>
                <input type="text" name="name" value="{{ request('name') }}" placeholder="{{ __('common.labels.name') }}" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.labels.description') }}:</label>
                <input type="text" name="description" value="{{ request('description') }}" placeholder="{{ __('common.labels.description') }}" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.labels.price') }} {{ __('common.labels.from') }}:</label>
                <input type="number" step="0.01" name="price_from" value="{{ request('price_from') }}" placeholder="{{ __('common.labels.from') }}" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('common.labels.price') }} {{ __('common.labels.to') }}:</label>
                <input type="number" step="0.01" name="price_to" value="{{ request('price_to') }}" placeholder="{{ __('common.labels.to') }}" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>
        </div>
        <div class="mt-3 flex gap-2">
            <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-sm text-sm hover:bg-orange-700 transition-colors">{{ __('common.actions.filter') }}</button>
            <a href="{{ route('meals.index') }}" class="px-4 py-2 border border-[#e3e3e0] rounded-sm text-sm hover:bg-[#f5f5f4]">{{ __('common.actions.reset') }}</a>
        </div>
    </form>

    @if($meals->isEmpty())
        <p class="mt-6 text-[#706f6c]">{{ __('common.empty.meals') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-[#e3e3e0] bg-white">
            <table class="min-w-full w-full table-auto text-sm">
                <thead class="bg-orange-600 text-white">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium">
                            <a href="{{ route('meals.index', ['rendezes_szerint' => 'name', 'rendezes_sorrend' => $rendezesszerint === 'name' && $rendezesSorrend === 'novekvo' ? 'csokkeno' : 'novekvo']) }}" class="underline">
                                {{ __('common.labels.name') }}
                                @if($rendezesszerint === 'name')
                                    @if($rendezesSorrend === 'novekvo')
                                        ↑
                                    @else
                                        ↓
                                    @endif
                                @endif
                            </a>
                        </th>
                        <th class="text-left px-4 py-3 font-medium">{{ __('common.labels.description') }}</th>
                        <th class="text-left px-4 py-3 font-medium">
                            <a href="{{ route('meals.index', ['rendezes_szerint' => 'price', 'rendezes_sorrend' => $rendezesszerint === 'price' && $rendezesSorrend === 'novekvo' ? 'csokkeno' : 'novekvo']) }}" class="underline">
                                {{ __('common.labels.price') }}
                                @if($rendezesszerint === 'price')
                                    @if($rendezesSorrend === 'novekvo')
                                        ↑
                                    @else
                                        ↓
                                    @endif
                                @endif
                            </a>
                        </th>
                        <th class="text-left px-4 py-3 font-medium">{{ __('common.labels.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @foreach($meals as $meal)
                        <tr class="hover:bg-[#f9fafb]">
                            <td class="px-4 py-3">{{ $meal->name }}</td>
                            <td class="px-4 py-3">{{ Str::limit($meal->description, 50) ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if($meal->price)
                                    {{ number_format($meal->price, 2, ',', ' ') }} Kč
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('meals.show', $meal) }}" class="px-3 py-1 border border-[#e3e3e0] rounded-sm hover:bg-[#f5f5f4]">{{ __('common.actions.detail') }}</a>
                                    <a href="{{ route('meals.edit', $meal) }}" class="px-3 py-1 border border-[#e3e3e0] rounded-sm hover:bg-[#f5f5f4]">{{ __('common.actions.edit') }}</a>
                                    <form action="{{ route('meals.destroy', $meal) }}" method="POST" onsubmit="return confirm('{{ __('common.confirm.delete_meal') }}');">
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
