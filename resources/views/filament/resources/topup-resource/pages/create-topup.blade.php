{{-- تحليل ذكي --}}
<div class="my-4">
    @if(!$analysisResult)
        <x-filament::button 
            wire:click="runAnalysis" 
            color="info"
            :disabled="$isAnalyzing"
        >
            تحليل ذكي للشحنة
        </x-filament::button>
    @else
        <div class="p-4 rounded-lg border"
            @class([
                'bg-green-50 border-green-300' => $riskLevel === 'low',
                'bg-yellow-50 border-yellow-300' => $riskLevel === 'medium',
                'bg-red-50 border-red-300' => $riskLevel === 'high'
            ])
        >
            <h3 class="font-bold mb-2">نتيجة التحليل</h3>
            <p class="text-sm whitespace-pre-line">{{ $analysisResult }}</p>
        </div>
    @endif
</div>
