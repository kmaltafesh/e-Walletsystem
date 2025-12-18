<div class="p-6 bg-white rounded-xl shadow-lg space-y-6">

    <h2 class="text-xl font-bold border-b pb-2">التحويل عبر رقم الهاتف</h2>

    <!-- رقم الهاتف -->
    <div class="space-y-1">
        <label class="font-medium text-sm">رقم جوال المستلم</label>
        <input 
            type="text"
            wire:model.live.debounce.400ms="phone"
            class="block w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-500"
            placeholder="05xxxxxxxx">
        @error('phone')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror

        @if($receiver)
            <div class="mt-2 p-2 bg-green-50 border border-green-200 rounded-lg text-sm text-green-700">
                <strong>المستلم:</strong> {{ $receiver->name }}
            </div>
        @endif

        @if($phone && !$receiver)
            <p class="text-red-600 text-xs mt-1">لا يوجد مستخدم بهذا الرقم.</p>
        @endif
    </div>

    <!-- المبلغ -->
    <div class="space-y-1">
        <label class="font-medium text-sm">المبلغ</label>
        <input 
            type="number"
            wire:model="amount"
            min="1"
            class="block w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
        @error('amount')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
 {{-- قسم التحليل --}}
            <div class="mb-6">
                @if(!$analysisResult)
                    <x-filament::button 
                        wire:click="runAnalysis" 
                        color="info"
                        :disabled="$isAnalyzing"
                        class="w-full"
                    >
                        <span wire:loading.remove wire:target="runAnalysis">
                            <x-heroicon-o-sparkles class="w-5 h-5 inline-block ml-2" />
                            تنفيذ التحليل الذكي
                        </span>
                        <span wire:loading wire:target="runAnalysis">
                            <svg class="animate-spin h-5 w-5 inline-block ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            جاري التحليل...
                        </span>
                    </x-filament::button>
                @else
                    {{-- عرض نتائج التحليل --}}
                    <div class="
                        @if($riskLevel === 'high') bg-red-50 border-red-200 dark:bg-red-900/30 dark:border-red-800
                        @elseif($riskLevel === 'medium') bg-yellow-50 border-yellow-200 dark:bg-yellow-900/30 dark:border-yellow-800
                        @else bg-green-50 border-green-200 dark:bg-green-900/30 dark:border-green-800
                        @endif
                        border-2 p-4 rounded-lg
                    ">
                        <div class="flex items-start mb-3">
                            @if($riskLevel === 'high')
                                <x-heroicon-o-exclamation-triangle class="w-1 h-1 text-red-100 dark:text-red-100 ml-2 flex-shrink-0" />
                            @elseif($riskLevel === 'medium')
                                <x-heroicon-o-exclamation-circle class="w-6 h-6 text-yellow-100 dark:text-yellow-100 ml-2 flex-shrink-0" />
                            @else
                                <x-heroicon-o-check-circle class="w-6 h-6 text-green-100 dark:text-green-100 ml-2 flex-shrink-0" />
                            @endif
                            <div>
                                <h4 class="font-bold text-lg
                                    @if($riskLevel === 'high') text-red-800 dark:text-red-300
                                    @elseif($riskLevel === 'medium') text-yellow-800 dark:text-yellow-300
                                    @else text-green-800 dark:text-green-300
                                    @endif
                                ">
                                    نتيجة التحليل الذكي
                                </h4>
                            </div>
                        </div>
                        <div class="prose prose-sm max-w-none
                            @if($riskLevel === 'high') text-red-900 dark:text-red-200
                            @elseif($riskLevel === 'medium') text-yellow-900 dark:text-yellow-200
                            @else text-green-900 dark:text-green-200
                            @endif
                        ">
                            {!! nl2br(e($analysisResult)) !!}
                        </div>
                    </div>
                @endif
            </div>

    <!-- زر التحويل -->
    <button 
        wire:click="confirmTransfer"
        wire:loading.attr="disabled"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg w-full hover:bg-blue-700 transition disabled:opacity-50">
        <span wire:loading.remove>تحويل</span>
        <span wire:loading>جارٍ التنفيذ...</span>
    </button>

    <!-- نافذة التأكيد -->
    @if($showConfirm)
        <div class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50">
            <div class="bg-white p-6 rounded-xl shadow-lg w-80 space-y-4">
                <h3 class="text-lg font-semibold text-center">تأكيد التحويل</h3>
                <div class="space-y-1 text-sm">
                    <p><strong>المستلم:</strong> {{ $receiver->name }}</p>
                    <p><strong>رقم الجوال:</strong> {{ $phone }}</p>
                    <p><strong>المبلغ:</strong> {{ $amount }} ILS</p>
                </div>
                <div class="flex justify-between pt-3">
                    <button wire:click="cancelTransfer" 
                        class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                        إلغاء
                    </button>
                    <button wire:click="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        تأكيد
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- الرصيد -->
    <div class="mt-4 p-4 bg-blue-50 rounded shadow">
        <p>رصيدك الحالي: 
            <span id="wallet-balance" class="font-bold transition-all duration-500">
                {{ $walletBalance ?? 0 }} ILS
            </span>
        </p>
    </div>

    <!-- سجل آخر التحويلات -->
    <div class="mt-6">
        <h3 class="font-semibold mb-2">آخر التحويلات</h3>
        @if(count($recentTransfers))
            <ul class="space-y-2">
                @foreach($recentTransfers as $transfer)
                    <li class="p-3 border rounded shadow flex justify-between items-center bg-green-50">
                        <div class="flex items-center space-x-2 space-x-reverse">
                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L10.586 9H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd"/>
                            </svg>
                            <span>إلى: {{ $transfer->receiverWallet->user->name ?? '-' }}</span>
                        </div>
                        <span class="font-bold">{{ $transfer->amount }} ILS</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-500 text-sm">لا توجد تحويلات بعد.</p>
        @endif
    </div>

</div>

@push('scripts')
<script>
</script>
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.min.js"></script>
<script src="{{asset('js/app.js')}}"></script>
<script>
(function() {
    console.log('=== Script Started ===');
    
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEcho);
    } else {
        initEcho();
    }
    
    function initEcho() {
        console.log('=== Initializing Echo ===');
        
        if (typeof Pusher === 'undefined') {
            console.error('❌ Pusher not loaded!');
            return;
        }
        console.log('✅ Pusher loaded');
        
        if (typeof Echo === 'undefined') {
            console.error('❌ Echo not loaded!');
            return;
        }
        console.log('✅ Echo loaded');
        
        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: '5f99178b8ea01fdc9e47',
            cluster: 'ap1',
            forceTLS: true,
        });
        
        console.log('✅ Echo initialized:', window.Echo);
        
        if (window.Livewire) {
            Livewire.hook('request', ({ options }) => {
                if (window.Echo?.connector?.socket?.id) {
                    options.headers = options.headers || {};
                    options.headers['X-Socket-Id'] = window.Echo.connector.socket.id;
                }
            });
            console.log('✅ Livewire hook registered');
        }
        
        const userId = {{ auth()->id() }};
        const channelName = 'user.' + userId;
        
        console.log('🎧 Subscribing to:', channelName);
        
        window.Echo.private(channelName)
            .listen('.TransferReceived', function(event) {
                console.log('🎉🎉🎉 TRANSFER RECEIVED!', event);
                
                alert('💰 تم استلام ' + event.amount + ' ريال من ' + event.sender);
                
                const balanceEl = document.getElementById('wallet-balance');
                if (balanceEl && event.newBalance) {
                    balanceEl.textContent = event.newBalance + ' ILS';
                    balanceEl.style.color = '#10b981';
                    balanceEl.style.fontWeight = 'bold';
                    balanceEl.style.fontSize = '1.3em';
                    
                    setTimeout(() => {
                        balanceEl.style.color = '';
                        balanceEl.style.fontSize = '';
                    }, 2000);
                }
                
                if (window.Livewire) {
                    Livewire.dispatch('refreshWalletData');
                }
            })
            .error(function(error) {
                console.error('❌ Echo error:', error);
            });
        
        console.log('✅ All setup complete!');
    }
})();
</script>
@endpush