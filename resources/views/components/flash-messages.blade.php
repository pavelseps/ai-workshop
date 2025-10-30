@if(session('success') || session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        @if(session('success'))
            <x-alert type="success" id="success-alert">
                {{ session('success') }}
            </x-alert>
        @endif

        @if(session('error'))
            <x-alert type="error" id="error-alert">
                {{ session('error') }}
            </x-alert>
        @endif
    </div>
@endif
