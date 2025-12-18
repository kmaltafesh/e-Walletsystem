@props(['icon', 'message'])

<div class="text-center py-8 text-gray-500">
    <x-filament::icon :icon="$icon" class="w-16 h-16 mx-auto mb-3 text-gray-300"/>
    <p>{{ $message }}</p>
</div>