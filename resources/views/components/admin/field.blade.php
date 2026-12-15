@props(['name', 'label', 'value' => null, 'type' => 'text', 'help' => null, 'rows' => null])
<div {{ $attributes->only('class') }}>
    <x-input-label :for="$name" :value="$label" />
    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows ?? 4 }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old($name, $value) }}</textarea>
    @elseif ($type === 'file')
        <input id="{{ $name }}" name="{{ $name }}" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0 file:bg-gray-800 file:px-4 file:py-2 file:text-white">
    @else
        <x-text-input :id="$name" :name="$name" :type="$type" class="mt-1 block w-full" :value="old($name, $value)" />
    @endif
    @if ($help)<p class="mt-1 text-xs text-gray-500">{{ $help }}</p>@endif
    <x-input-error :messages="$errors->get($name)" class="mt-2" />
</div>
