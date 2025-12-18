<x-filament::page>
    <div class="max-w-lg mx-auto bg-white shadow-lg rounded-xl p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">إعدادات الحساب</h2>

        <form wire:submit.prevent="submit" class="space-y-5">
            {{ $this->form }}
            
            <x-filament::button type="submit" color="primary" class="w-full py-3 text-lg rounded-xl shadow-md hover:shadow-lg transition-all">
                حفظ التغييرات
            </x-filament::button>
        </form>
    </div>
</x-filament::page>
