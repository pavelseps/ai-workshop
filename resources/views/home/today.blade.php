@extends('layouts.app')

@section('content')
<div class="max-w-5xl">
    <h1 class="text-2xl font-semibold mb-1">Dnešní nabídka</h1>
    <p class="text-[#706f6c] mb-4">{{ $date->isoFormat('D. M. YYYY') }}</p>

    @if($menus->isEmpty())
        <p class="text-[#706f6c]">Pro dnešek nejsou k dispozici žádná jídla.</p>
    @else
        <div>
            <div class="flex gap-2 border-b border-[#e3e3e0] mb-4">
                @foreach($canteens as $canteen)
                    <button
                        class="px-3 py-2 text-sm rounded-t-sm border border-b-0 border-transparent"
                        data-tab-target="canteen-{{ $canteen->id }}"
                        aria-selected="{{ $activeCanteenId === $canteen->id ? 'true' : 'false' }}"
                        style="{{ $activeCanteenId === $canteen->id ? 'border-color:#e3e3e0;border-bottom-color:#fff;background:#fff' : '' }}"
                    >
                        {{ $canteen->name }}
                    </button>
                @endforeach
            </div>

            @foreach($canteens as $canteen)
                @php
                    $rows = $menus->filter(fn($m) => $m->canteen_id === $canteen->id);
                @endphp
                <div
                    id="canteen-{{ $canteen->id }}"
                    class="tab-panel {{ $activeCanteenId === $canteen->id ? '' : 'hidden' }}"
                >
                    <div class="overflow-hidden border border-[#e3e3e0] rounded-sm">
                        <table class="w-full text-sm">
                            <thead class="bg-[#f5f5f4]">
                                <tr>
                                    <th class="text-left px-4 py-3 font-medium">Jídlo</th>
                                    <th class="text-left px-4 py-3 font-medium">Popis</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($rows as $menu)
                                <tr class="border-t border-[#e3e3e0]">
                                    <td class="px-4 py-3 align-top">{{ $menu->meal->name }}</td>
                                    <td class="px-4 py-3 align-top">{{ $menu->meal->description }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-4 py-3 text-[#706f6c]" colspan="2">V této jídelně dnes nic není.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = Array.from(document.querySelectorAll('[data-tab-target]'));
            const panels = Array.from(document.querySelectorAll('.tab-panel'));
            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetId = btn.getAttribute('data-tab-target');
                    buttons.forEach(b => b.setAttribute('aria-selected', 'false'));
                    btn.setAttribute('aria-selected', 'true');
                    panels.forEach(p => p.classList.add('hidden'));
                    const target = document.getElementById(targetId);
                    if (target) target.classList.remove('hidden');
                    // update URL query (canteen_id) without reload
                    const id = targetId.replace('canteen-', '');
                    const url = new URL(window.location);
                    url.searchParams.set('canteen_id', id);
                    window.history.replaceState({}, '', url);
                });
            });
        });
        </script>
    @endif
</div>
@endsection


