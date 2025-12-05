@extends('layouts.app')

@section('title', __('pages.canteens.create_title'))

@section('content')
<div>
    <h1 class="text-2xl font-semibold mb-1">{{ __('pages.canteens.create_title') }}</h1>

    <form action="{{ route('canteens.store') }}" method="POST" class="mt-4 max-w-2xl">
        @csrf

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium mb-1">{{ __('common.labels.name') }} *</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="location" class="block text-sm font-medium mb-1">{{ __('common.labels.location') }}</label>
            <input type="text" name="location" id="location" value="{{ old('location') }}" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
            @error('location')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="description" class="block text-sm font-medium mb-1">{{ __('common.labels.description') }}</label>
            <textarea name="description" id="description" rows="4" class="w-full border border-[#e3e3e0] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-2">
            <a href="{{ route('canteens.index') }}" class="px-4 py-2 border border-[#e3e3e0] rounded-sm text-sm hover:bg-[#f5f5f4]">{{ __('common.actions.cancel') }}</a>
            <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-sm text-sm hover:bg-orange-700">{{ __('pages.canteens.create_submit') }}</button>
        </div>
    </form>
</div>
@endsection
