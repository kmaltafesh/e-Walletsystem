<div>
    @if($user && !$user->two_factor_secret)
        <p class="mb-3">اضغط على الزر لتفعيل المصادقة الثنائية.</p>
        <x-filament::button color="success" wire:click="enable2FA">
            تفعيل المصادقة الثنائية
        </x-filament::button>

        @if($qrCodeUrl)
            <div class="mt-4 flex justify-center">
                {!! $qrCodeUrl !!}
            </div>
        @endif
    @else
        <p class="mb-3">أكواد الاسترداد (احفظها في مكان آمن)</p>
        <div class="grid grid-cols-2 gap-2 text-center font-mono mb-4">
            @foreach($recoveryCodes as $code)
                <div class="p-2 bg-gray-100 rounded border">{{ $code }}</div>
            @endforeach
        </div>

        <div class="flex gap-2">
            <x-filament::button color="primary" wire:click="regenerateRecoveryCodes">
                إعادة إنشاء الأكواد
            </x-filament::button>
            <x-filament::button color="danger" wire:click="disable2FA">
                تعطيل المصادقة الثنائية
            </x-filament::button>
        </div>

        <p class="text-sm text-gray-600 mt-2">
            * كل كود يُستخدم مرة واحدة فقط.
        </p>
    @endif
</div>
