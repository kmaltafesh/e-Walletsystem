<?php

namespace App\Observers;

use App\Models\Topup;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // لاستخدام دالة Str::uuid() بسهولة

class TopupObserver
{
    /**
     * التعامل مع حدث "updated" الخاص بنموذج Topup.
     * هذا المنطق يتم تنفيذه فقط عند تغيير حالة الشحن إلى 'approved'.
     */
    public function updated(Topup $topup): void
    {
        // 1. الشرط الأساسي: يجب أن تكون الحالة الجديدة 'approved'.
        if ($topup->status === 'approved') {

            // 2. التحقق من أن حقل 'status' هو الحقل الذي تم تغييره فعلياً.
            if ($topup->isDirty('status')) {

                // 3. التحقق من أن الحالة الأصلية لم تكن 'approved' لمنع التكرار (Double Charging).
                if ($topup->getOriginal('status') !== 'approved') {

                    // الحصول على المحفظة المرتبطة.
                    $wallet = $topup->wallet;

                    if ($wallet instanceof Model) {
                        // 4. الزيادة الذرية (Atomic Increment): إضافة المبلغ بأمان إلى رصيد المحفظة في قاعدة البيانات.
                        $wallet->increment('balance', $topup->amount);
                        
                        // 5. تحديث النموذج: إعادة تحميل نموذج المحفظة للحصول على الرصيد الجديد الدقيق (balance_after).
                        $wallet->refresh(); 

                        // 6. تسجيل المعاملة المالية (Transaction Log).
                        Transaction::create([
                            'amount'          => $topup->amount,
                            'uuid'            => (string) Str::uuid(),
                            'type'            => 'credit',        // شحن رصيد إيجابي
                            'wallet_id'       => $wallet->id,
                            'status'          => 'approved',
                            'reference_type'  => get_class($topup), // App\Models\Topup
                            'reference_id'    => $topup->id,
                            'balance_after'   => $wallet->balance, // الرصيد بعد التحديث
                        ]);
                    }
                }
            }
        }
    }
}