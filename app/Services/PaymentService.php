<?php
// app/Services/PaymentService.php

namespace App\Services;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Exception;

class PaymentService
{
    /**
     * تنفيذ عملية دفع فاتورة
     * * @param User $user المستخدم الذي يدفع
     * @param Bill $bill الفاتورة المراد دفعها
     * @param float $amount المبلغ المراد دفعه
     * @return Payment سجل الدفع المكتمل
     * @throws Exception إذا فشل الرصيد أو الاتصال الخارجي
     */
    public function processPayment(User $user, Bill $bill, float $amount): Payment
    {
        return DB::transaction(function () use ($user, $bill, $amount) {
            
            // 1. جلب وقفل محفظة المستخدم
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();

            if (!$wallet || $wallet->balance < $amount) {
                // نستخدم هنا "المحفظة غير كافية" بدلاً من "الرصيد غير كافٍ" لأنه قد يكون الـ Wallet نفسه غير موجود.
                throw new Exception("رصيد المحفظة غير كافٍ.");
            }

            // 2. إنشاء سجل دفع مبدئي (للتوثيق)
            $payment = Payment::create([
                'user_id' => $user->id,
                'bill_id' => $bill->id,
                'amount' => $amount,
                'status' => 'pending',
            ]);

            // --- محاكاة الاتصال بـ API الفوترة الخارجي ---
            $billerResponse = $this->callBillerApi($bill, $amount); 

            if ($billerResponse['status'] === 'success') {
                
                // 3. خصم المبلغ من المحفظة
                $wallet->decrement('balance', $amount);

                // 4. تسجيل الحركة في السجل المالي الموحد (الخصم)
                $wallet->transactions()->create([
                    'amount' => -$amount, // قيمة سالبة (خصم)
                    'balance_after' => $wallet->fresh()->balance, // قراءة الرصيد بعد الخصم
                    'type' => 'bill_payment',
                    'status' => 'completed',
                    'description' => "دفع فاتورة: {$bill->name}",
                    'reference_type' => Payment::class, // الربط البوليمورفيك
                    'reference_id' => $payment->id,
                ]);

                // 5. إنهاء حالة الدفع
                $payment->update(['status' => 'completed']);
                return $payment;

            } else {
                // إذا فشل الدفع الخارجي، يتم تحديث حالة الدفع إلى "فشل"
                $payment->update(['status' => 'failed', 'external_reference' => $billerResponse['ref'] ?? null]);
                // رمي استثناء لضمان التراجع عن أي تغييرات (بفضل DB::transaction)
                throw new Exception("فشل الاتصال بنظام الفوترة: " . $billerResponse['error']);
            }
        });
    }

    /**
     * دالة وهمية لمحاكاة اتصال خارجي
     * * @param Bill $bill
     * @param float $amount
     * @return array
     */
    private function callBillerApi(Bill $bill, float $amount) 
    {
        // هذه هي دالة المحاكاة الافتراضية للنجاح
        return [
            'status' => 'success', 
            'ref' => uniqid('external_'), 
            'error' => null
        ]; 
    }
}