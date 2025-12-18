@props(['title', 'value', 'icon', 'color' => 'indigo'])

@php
    $colorClasses = [
        'indigo' => 'from-indigo-50 to-indigo-100 text-indigo-600 bg-indigo-200 text-indigo-900',
        'green' => 'from-green-50 to-green-100 text-green-600 bg-green-200 text-green-900',
        'yellow' => 'from-yellow-50 to-yellow-100 text-yellow-600 bg-yellow-200 text-yellow-900',
    ];
    
    [$gradient, $textColor, $bgColor, $darkColor] = explode(' ', $colorClasses[$color] ?? $colorClasses['indigo']);
@endphp

<div class="p-6 bg-gradient-to-br {{ $gradient }} rounded-xl shadow-md hover:shadow-lg transition-shadow">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm {{ $textColor }} font-medium mb-1">{{ $title }}</p>
            <p class="text-3xl font-bold {{ $darkColor }}">{{ $value }}</p>
        </div>
        <div class="p-3 {{ $bgColor }} rounded-lg">
            <x-filament::icon :icon="$icon" class="w-8 h-8 {{ $textColor }}"/>
        </div>
    </div>
</div>