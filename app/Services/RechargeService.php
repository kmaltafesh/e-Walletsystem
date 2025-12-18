<?php

namespace App\Services;

use App\Models\Topup;
use App\Models\Wallet;
use App\Models\RechargePoint;
use App\Models\RechargeTransaction;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Exception;

class RechargeService
{
    /**
     * الموافقة على طلب شحن وتنفيذه مالياً
     *
     * @param int $agentUserId  معرف المستخدم (الوكيل)
     * @param int $topupId      معرف طلب الشحن
     * @return RechargeTransaction
     */
    public function approveTopup(int $agentUserId, int $topupId)
    {
        return DB::transaction(function () use ($agentUserId, $topupId) {
            
            // 1. جلب وقفل طلب الشحن (لضمان عدم معالجته مرتين)
            $topup = Topup::where('id', $topupId)->lockForUpdate()->first();

            if (!$topup) {
                throw new Exception("طلب الشحن غير موجود.");
            }

            if ($topup->status !== 'pending') {
                throw new Exception("هذا الطلب تمت معالجته مسبقاً.");
            }

            // 2. جلب نقطة الشحن الخاصة بالوكيل والتحقق من رصيدها
            // نفترض هنا أن جدول recharge_points يحتوي على agent_id أو مرتبط بالمستخدم
            $agentPoint = RechargePoint::where('agent_id', $agentUserId)->lockForUpdate()->first();

            if (!$agentPoint) {
                throw new Exception("هذا المستخدم ليس وكيلاً معتمداً.");
            }

            if ($agentPoint->balance < $topup->amount) {
                throw new Exception("رصيد نقطة الشحن غير كافٍ.");
            }

            // 3. الخصم من رصيد الوكيل (نقطة الشحن)
            $agentPoint->decrement('balance', $topup->amount);

            // 4. إنشاء سجل "الموافقة" (RechargeTransaction)
            $approval = RechargeTransaction::create([
                'topup_id'        => $topup->id,
                'agent_id'        => $agentUserId,
                'approved_amount' => $topup->amount,
                'status'          => 'approved',
            ]);

            // 5. إضافة الرصيد لمحفظة المستخدم (المستفيد)
            $userWallet = Wallet::where('user_id', $topup->user_id)->lockForUpdate()->first();
            
            // إنشاء محفظة إذا لم تكن موجودة (اختياري)
            if (!$userWallet) {
                 $userWallet = Wallet::create([
                     'user_id' => $topup->user_id, 
                     'balance' => 0, 
                     'currency' => 'ILS' // العملة الافتراضية
                 ]);
            }

            $userWallet->increment('balance', $topup->amount);

            // 6. تسجيل الحركة في السجل المالي الموحد (Transactions)
            // نربط الحركة المالية بسجل الموافقة ($approval) وليس طلب الشحن فقط
            $transaction = new Transaction();
            $transaction->wallet_id = $userWallet->id;
            $transaction->amount = $topup->amount; // موجب (إيداع)
            $transaction->balance_after = $userWallet->balance;
            $transaction->type = 'topup';
            $transaction->status = 'completed';
            
            // الربط البوليمورفيك مع سجل الموافقة
            $transaction->reference()->associate($approval);
            $transaction->save();

            // 7. تحديث حالة الطلب الأصلي
            $topup->update(['status' => 'completed']);

            return $approval;
        });
    }
}