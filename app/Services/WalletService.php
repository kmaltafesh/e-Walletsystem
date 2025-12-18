<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\Transfer;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Exception;

class WalletService
{
    public function transfer(Wallet $senderWallet, Wallet $receiverWallet, float $amount, ?string $note = null)
    {
        // نبدأ معاملة قاعدة بيانات (Database Transaction)
        // هذا يعني: إما أن تنجح كل الخطوات أو تفشل كلها (لا يضيع المال في المنتصف)
        return DB::transaction(function () use ($senderWallet, $receiverWallet, $amount, $note) {
            
            // 1. قفل السجلات (Pessimistic Locking) 🔥 مهم جداً
            // نمنع أي عملية أخرى من تعديل رصيد المرسل أثناء تنفيذ هذا الكود
            // لتجنب مشكلة (Race Condition) إذا ضغط المستخدم مرتين بسرعة
            $sender = Wallet::where('id', $senderWallet->id)->lockForUpdate()->first();
            
            // 2. التحقق من الرصيد
            if ($sender->balance < $amount) {
                throw new Exception("رصيد المحفظة غير كافٍ لإتمام العملية.");
            }

            // 3. إنشاء سجل التحويل (الإيصال - Transfer Model)
            $transfer = Transfer::create([
                'sender_wallet_id'   => $senderWallet->id,
                'receiver_wallet_id' => $receiverWallet->id,
                'amount'             => $amount,
                'note'               => $note,
                'status'             => 'completed',
            ]);

            // 4. خصم من المرسل (Debit)
            $sender->balance -= $amount;
            $sender->save();

            // تسجيل الحركة في سجل المعاملات الموحد
            $this->recordTransaction(
                $sender, 
                -$amount, 
                'transfer_out', 
                $transfer
            );

            // 5. إضافة للمستقبل (Credit)
            // نحتاج لقفل المستقبل أيضاً لضمان دقة الرصيد
            $receiver = Wallet::where('id', $receiverWallet->id)->lockForUpdate()->first();
            $receiver->balance += $amount;
            $receiver->save();

            // تسجيل الحركة في سجل المعاملات الموحد
            $this->recordTransaction(
                $receiver, 
                $amount, 
                'transfer_in', 
                $transfer
            );

            return $transfer;
        });
    }

    // دالة مساعدة لتسجيل المعاملات في جدول transactions
    private function recordTransaction(Wallet $wallet, float $amount, string $type, $reference)
    {
        $transaction = new Transaction();
        $transaction->wallet_id = $wallet->id;
        $transaction->amount = $amount;
        $transaction->balance_after = $wallet->balance; // الرصيد الجديد
        $transaction->type = $type;
        $transaction->status = 'completed';
        
        // الربط البوليمورفيك (السحري) ✨
        // سيربط المعاملة بـ App\Models\Transfer ورقم الآيدي
        $transaction->reference()->associate($reference);
        
        $transaction->save();
    }
}