<x-filament-panels::page>

    {{-- نموذج التحويل --}}
    <form wire:submit.prevent="submit" class="space-y-6">
        {{ $this->form }}

        <x-filament::button
            type="submit"
            color="success"
            :disabled="$isSubmitting"
        >
            <span wire:loading.remove wire:target="submit">متابعة</span>
            <span wire:loading wire:target="submit">جاري التحميل...</span>
        </x-filament::button>
    </form>

    {{-- Modal باستخدام Alpine --}}
    <div 
        x-data="{ open: @entangle('showConfirmModal') }"
        x-show="open"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
        style="display: none;"
    >
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg max-w-2xl w-full mx-4 shadow-lg max-h-[90vh] overflow-y-auto">

            <h2 class="text-xl font-bold mb-6 text-center text-gray-900 dark:text-white">
                تأكيد عملية التحويل
            </h2>

            {{-- تفاصيل التحويل --}}
            <div class="space-y-4 mb-6">
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-white">تفاصيل التحويل</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">المرسل:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $confirmData['sender_name'] ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">المستقبل:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $confirmData['receiver_name'] ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">رقم الهاتف:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $confirmData['receiver_phone'] ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-t pt-2 dark:border-gray-600">
                            <span class="text-gray-600 dark:text-gray-300">المبلغ:</span>
                            <span class="font-bold text-lg text-green-600 dark:text-green-400">{{ number_format($confirmData['amount'] ?? 0, 2) }} ILS</span>
                        </div>
                        @if(!empty($confirmData['note']))
                        <div class="border-t pt-2 dark:border-gray-600">
                            <span class="text-gray-600 dark:text-gray-300">الملاحظة:</span>
                            <p class="text-gray-900 dark:text-white mt-1">{{ $confirmData['note'] }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- معلومات الرصيد --}}
                <div class="bg-blue-50 dark:bg-blue-900/30 p-4 rounded-lg">
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-700 dark:text-gray-300">الرصيد الحالي:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ number_format($confirmData['current_balance'] ?? 0, 2) }} ILS</span>
                        </div>
                        <div class="flex justify-between border-t pt-2 dark:border-blue-800">
                            <span class="text-gray-700 dark:text-gray-300">الرصيد بعد التحويل:</span>
                            <span class="font-bold text-gray-900 dark:text-white">{{ number_format($confirmData['remaining_balance'] ?? 0, 2) }} ILS</span>
                        </div>
                    </div>
                </div>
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

            {{-- أزرار الإجراء --}}
            <div class="flex justify-end gap-3 pt-4 border-t dark:border-gray-700">
                <x-filament::button 
                    color="danger" 
                    wire:click="cancelTransfer"
                    outlined
                >
                    <x-heroicon-o-x-mark class="w-5 h-5 ml-2" />
                    إلغاء
                </x-filament::button>

                <x-filament::button 
                    color="success" 
                    wire:click="confirmTransfer"
                >
                    <x-heroicon-o-check class="w-5 h-5 ml-2" />
                    تأكيد التحويل
                </x-filament::button>
            </div>

        </div>
    </div>

    {{-- إضافة Styles مخصصة --}}
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

</x-filament-panels::page>