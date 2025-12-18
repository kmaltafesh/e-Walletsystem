@props(['topup'])

@php
    $statusConfig = [
        'approved' => ['class' => 'bg-green-100 text-green-700', 'text' => '✓ موافق عليه'],
        'pending' => ['class' => 'bg-yellow-100 text-yellow-700', 'text' => '⏳ قيد المراجعة'],
        'rejected' => ['class' => 'bg-red-100 text-red-700', 'text' => '✗ مرفوض'],
    ];
    
    $status = $statusConfig[$topup->status] ?? $statusConfig['pending'];
@endphp

<li class="p-4 border border-gray-200 rounded-lg hover:shadow-md transition-shadow">
    <div class="flex justify-between items-center">
        <div>
            <p class="font-semibold text-gray-800">{{ number_format($topup->amount, 2) }} ر.س</p>
            <p class="text-sm text-gray-500">{{ $topup->created_at->format('Y-m-d H:i') }}</p>
        </div>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $status['class'] }}">
            {{ $status['text'] }}
        </span>
    </div>
</li>