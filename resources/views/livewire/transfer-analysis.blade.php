<div class="space-y-4">

    <div>
        <h3 class="text-lg font-semibold">تفاصيل التحويل</h3>
        <p class="text-sm text-gray-600">
            المرسل: {{ $transfer->senderWallet->user->name ?? '-' }} <br>
            المستقبل: {{ $transfer->receiverWallet->user->name ?? '-' }} <br>
            المبلغ: {{ $transfer->amount }} ILS
        </p>
    </div>

    <div>
        <h4 class="font-medium">نتيجة تحليل الذكاء الاصطناعي</h4>

        @if($analysis)
            <div class="p-4 bg-gray-50 border rounded">
                {!! nl2br(e($analysis)) !!}
            </div>
        @else
            <p class="text-sm text-gray-500">
                لم يتم تنفيذ التحليل بعد. اضغط "تنفيذ التحليل" للتشغيل.
            </p>

          
        @endif
    </div>

</div>
