@props(['title', 'action' => null, 'actionLabel' => null])
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2>{{ $title }}</h2>
            @if ($action)<a href="{{ $action }}" class="adm-btn"><x-icon name="plus" /> {{ $actionLabel }}</a>@endif
        </div>
    </x-slot>
    <div class="adm-card">{{ $slot }}</div>
</x-app-layout>
