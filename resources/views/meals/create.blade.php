@extends('layouts.app')

@section('title', 'Přidat jídlo')

@section('content')
<div>
    <h1 class="text-2xl font-semibold mb-1">Přidat jídlo</h1>

    <form action="{{ route('meals.store') }}" method="POST" class="mt-4 max-w-2xl">
        @csrf
        @include('meals._form', ['allergens' => $allergens])

        <div class="flex gap-2">
            <a href="{{ route('meals.index') }}" class="px-4 py-2 border border-[#e3e3e0] rounded-sm text-sm hover:bg-[#f5f5f4]">Zrušit</a>
            <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-sm text-sm hover:bg-orange-700">Vytvořit jídlo</button>
        </div>
    </form>
</div>
@endsection
