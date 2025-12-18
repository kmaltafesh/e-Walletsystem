@props(['payment'])

<li class="p-4 border border-gray-200 rounded-lg hover:shadow-md transition-shadow">
    <div class="flex justify-between items-center">
        <div>
            <p class="font-semibold text-gray-800">{{ number_format($payment->amount, 2) }} ر.س</p>
            <p class="text-sm text-gray-500">{{ $payment->type }}</p>
        </div>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
            {{ $payment->status == 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
            {{ $payment->status == 'completed' ? '✓ مكتمل' : '⏳ قيد المعالجة' }}
        </span>
    </div>
</li>