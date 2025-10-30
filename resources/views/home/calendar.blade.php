@extends('layouts.app')

@section('content')
<div class="max-w-6xl">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-2xl font-semibold">Kalendář jídel</h1>
            <p class="text-[#706f6c]">{{ $currentMonth->isoFormat('MMMM YYYY') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a class="px-3 py-1 border border-[#e3e3e0] rounded-sm text-sm hover:bg-[#f5f5f4]" href="{{ route('home', ['month' => $prevMonth]) }}">Předchozí</a>
            <a class="px-3 py-1 border border-[#e3e3e0] rounded-sm text-sm hover:bg-[#f5f5f4]" href="{{ route('home') }}">Dnes</a>
            <a class="px-3 py-1 border border-[#e3e3e0] rounded-sm text-sm hover:bg-[#f5f5f4]" href="{{ route('home', ['month' => $nextMonth]) }}">Další</a>
        </div>
    </div>

    <div class="grid grid-cols-7 gap-2 text-sm mb-2 text-[#706f6c]">
        <div>Po</div>
        <div>Út</div>
        <div>St</div>
        <div>Čt</div>
        <div>Pá</div>
        <div>So</div>
        <div>Ne</div>
    </div>

    <div class="grid grid-cols-7 gap-2">
        @foreach($weeks as $week)
            @foreach($week as $day)
                @php
                    $isToday = $day['date']->isSameDay($today);
                @endphp
                <div class="border border-[#e3e3e0] rounded-sm min-h-32 p-2 {{ $day['inMonth'] ? 'bg-white' : 'bg-[#fafafa]' }}">
                    <div class="flex items-center justify-between mb-1">
                        <div class="text-xs {{ $day['inMonth'] ? 'text-[#3f3f3d]' : 'text-[#a3a3a1]' }}">
                            {{ $day['date']->isoFormat('D. M.') }}
                        </div>
                        @if($isToday)
                            <span class="text-[10px] px-1 py-0.5 rounded-sm bg-orange-100 text-orange-700">Dnes</span>
                        @endif
                    </div>
                    <div class="space-y-1">
                        @forelse($day['menus'] as $menu)
                            <div class="text-xs">
                                <span class="font-medium">{{ $menu->meal->name }}</span>
                                <span class="text-[#706f6c]">— {{ $menu->canteen->name }}</span>
                            </div>
                        @empty
                            <div class="text-xs text-[#a3a3a1]">&nbsp;</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        @endforeach
    </div>

    <div class="mt-6">
        <a href="{{ route('home.today') }}" class="underline text-sm">Dnešní nabídka</a>
    </div>
</div>
@endsection


