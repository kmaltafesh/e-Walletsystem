{{-- resources/views/components/stat-card.blade.php --}}
@props(['title', 'value', 'icon', 'color' => 'indigo'])

@php
    $colorClasses = [
        'indigo' => 'from-indigo-50 to-indigo-100 text-indigo-600 bg-indigo-200',
        'green' => 'from-green-50 to-green-100 text-green-600 bg-green-200',
        'yellow' => 'from-yellow-50 to-yellow-100 text-yellow-600 bg-yellow-200',
    ];
    
    $classes = $colorClasses[$color] ?? $colorClasses['indigo'];
    [$gradient, $textColor, $bgColor] = explode(' ', $classes);
@endphp

<div class="p-6 bg-gradient-to-br {{ $gradient }} rounded-xl shadow-md hover:shadow-lg transition-shadow">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm {{ $textColor }} font-medium mb-1">{{ $title }}</p>
            <p class="text-3xl font-bold {{ str_replace('600', '900', $textColor) }}">{{ $value }}</p>
        </div>
        <div class="p-3 {{ $bgColor }} rounded-lg">
            <x-filament::icon :icon="$icon" class="w-8 h-8 {{ $textColor }}"/>
        </div>
    </div>
</div>

{{-- resources/views/components/empty-state.blade.php --}}
@props(['icon', 'message'])

<div class="text-center py-8 text-gray-500">
    <x-filament::icon :icon="$icon" class="w-16 h-16 mx-auto mb-3 text-gray-300"/>
    <p>{{ $message }}</p>
</div>

{{-- resources/views/components/status-badge.blade.php --}}
@props(['isPaid'])

<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
    {{ $isPaid ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
    {{ $isPaid ? '✓ مدفوعة' : '✗ غير مدفوعة' }}
</span>

{{-- resources/views/components/transaction-type.blade.php --}}
@props(['transaction'])

@switch($transaction->type)
    @case('transfer')
        <span class="font-semibold text-blue-700">تحويل مالي</span>
        <br>
        <small class="text-gray-500">
            من: {{ $transaction->reference->senderWallet->user->name ?? 'N/A' }} 
            إلى: {{ $transaction->reference->receiverWallet->user->name ?? 'N/A' }}
        </small>
        @break

    @case('bill_payment')
        <span class="font-semibold text-indigo-700">دفع فاتورة</span>
        <br>
        <small class="text-gray-500">
            الفاتورة: {{ $transaction->reference->bill->name ?? 'غير متوفر' }} 
            ({{ $transaction->reference->bill->reference_code ?? 'N/A' }})
        </small>
        @break
    
    @case('topup')
        <span class="font-semibold text-yellow-700">شحن رصيد</span>
        @break

    @default
        <span class="font-semibold text-gray-700">{{ $transaction->type }}</span>
@endswitch

{{-- resources/views/components/payment-item.blade.php --}}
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

{{-- resources/views/components/topup-item.blade.php --}}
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

{{-- resources/views/components/data-table.blade.php --}}
@props(['items', 'columns'])

<div class="overflow-x-auto">
    <table class="w-full text-sm border-collapse">
        <thead>
            <tr class="bg-gray-100 border-b-2 border-gray-200">
                @foreach($columns as $column)
                    <th class="px-4 py-3 text-right font-semibold text-gray-700">{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>