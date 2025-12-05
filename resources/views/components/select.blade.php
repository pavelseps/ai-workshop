@props([
    'label' => null,
    'name' => '',
    'error' => null,
    'required' => false,
    'options' => [],
])

<div {{ $attributes->only('class') }}>
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-neutral-700 mb-2">
            {{ $label }}
            @if($required)
                <span class="text-accent-600">*</span>
            @endif
        </label>
    @endif

    <select
        name="{{ $name }}"
        id="{{ $name }}"
        {{ $attributes->except('class')->merge([
            'class' => 'block w-full pl-4 pr-10 py-2.5 bg-white border rounded-lg text-neutral-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200 appearance-none bg-[url(\'data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20fill%3D%22none%22%20viewBox%3D%220%200%2020%2020%22%3E%3Cpath%20stroke%3D%22%236b7280%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%20stroke-width%3D%221.5%22%20d%3D%22m6%208%204%204%204-4%22%2F%3E%3C%2Fsvg%3E\')] bg-[length:1.5rem] bg-[right_0.5rem_center] bg-no-repeat ' . ($error ? 'border-accent-500 focus:ring-accent-500' : 'border-neutral-300')
        ]) }}
    >
        {{ $slot }}
    </select>

    @if($error)
        <p class="mt-1 text-sm text-accent-600">{{ $error }}</p>
    @endif
</div>
