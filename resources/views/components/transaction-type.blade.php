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