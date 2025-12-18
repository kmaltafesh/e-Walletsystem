<x-filament::page>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @livewire(\App\Filament\Widgets\StatsOverview::class)
    </div>

    <div class="mt-6 grid grid-cols-1 xl:grid-cols-2 gap-4">
        @livewire(\App\Filament\Widgets\UsersChart::class)
        {{-- يمكنك إضافة مخططات أخرى هنا --}}
    {{-- </div> --}}
</x-filament::page>
