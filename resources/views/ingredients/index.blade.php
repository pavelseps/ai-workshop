@extends('layouts.app')

@section('title', __('pages/ingredients.title'))

@section('content')
<div>
    <h1 class="text-2xl font-semibold mb-1">{{ __('pages/ingredients.title') }}</h1>
    <p class="text-[#706f6c] mb-4">{{ __('pages/ingredients.subtitle') }}</p>
    <a href="{{ route('ingredients.create') }}" class="inline-block px-4 py-2 bg-orange-600 text-white rounded-sm text-sm hover:bg-orange-700 transition-colors">{{ __('pages/ingredients.create_button') }}</a>

    @if($ingredients->isEmpty())
        <p class="mt-6 text-[#706f6c]">{{ __('common.empty.ingredients') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-[#e3e3e0] bg-white">
            <table class="min-w-full w-full table-auto text-sm">
                <thead class="bg-orange-600 text-white">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium">{{ __('common.labels.name') }}</th>
                        <th class="text-left px-4 py-3 font-medium">{{ __('common.labels.note') }}</th>
                        <th class="text-left px-4 py-3 font-medium">{{ __('common.labels.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e3e0]">
                    @foreach($ingredients as $ingredient)
                        <tr class="hover:bg-[#f9fafb]">
                            <td class="px-4 py-3">{{ $ingredient->name }}</td>
                            <td class="px-4 py-3">{{ Str::limit($ingredient->note, 80) ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('ingredients.show', $ingredient) }}" class="px-3 py-1 border border-[#e3e3e0] rounded-sm hover:bg-[#f5f5f4]">{{ __('common.actions.detail') }}</a>
                                    <a href="{{ route('ingredients.edit', $ingredient) }}" class="px-3 py-1 border border-[#e3e3e0] rounded-sm hover:bg-[#f5f5f4]">{{ __('common.actions.edit') }}</a>
                                    <form action="{{ route('ingredients.destroy', $ingredient) }}" method="POST" onsubmit="return confirm('{{ __('common.confirm.delete_ingredient') }}');">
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



