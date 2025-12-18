<?php

namespace App\Observers;

use App\Models\Payment;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentObserver
{
    /**
     * عند إنشاء عملية الدفع
     */
    public function created(Payment $payment)
    {
        $this->processPayment($payment);
    }

    /**
     * عند تحديث العملية
     */
    public function updated(Payment $payment)
    {
        // افترض أننا نريد تعديل الرصيد إذا تغير type أو amount أو status
        $this->revertAndProcessPayment($payment);
    }

    /**
     * عند حذف العملية
     */
    public function deleted(Payment $payment)
    {
        $this->revertPayment($payment);
    }

    /**
     * معالجة الدفع
     */
    protected function processPayment(Payment $payment)
    {
        $wallet = $payment->wallet;
        if (!$wallet) return;

        // نفذ فقط إذا كانت العملية مكتملة
        if ($payment->status !== 'completed') return;

        // منع التنفيذ المزدوج
        if ($payment->processed_at ?? false) return;

        try {
            DB::transaction(function () use ($wallet, $payment) {
                switch ($payment->type) {
                    case 'deposit':
                        $wallet->increment('balance', $payment->amount);
                        $this->createTransaction($wallet, $payment, 'credit');
                        break;

                    case 'withdrawal':
                        $updated = $wallet->newQuery()
                            ->where('id', $wallet->id)
                            ->where('balance', '>=', $payment->amount)
                            ->decrement('balance', $payment->amount);

                        if ($updated === 0) {
                            throw new \Exception("Insufficient balance");
                        }

                        $wallet->refresh();
                        $this->createTransaction($wallet, $payment, 'debit');
                        break;

                    case 'transfer':
                        // لا تتعامل مع التحويل هنا، يدار عبر TransferObserver
                        break;
                }

                // منع التنفيذ المزدوج
$payment->saveQuietly(['processed_at' => now()]);
            });
        } catch (\Exception $e) {
            $payment->update([
                'status' => 'failed',
                'notes'  => ($payment->notes ?? '') . " | Error: " . $e->getMessage(),
            ]);
        }
    }

    /**
     * التراجع عن العملية القديمة ثم إعادة تنفيذها بعد التحديث
     */
    protected function revertAndProcessPayment(Payment $payment)
    {
        $wallet = $payment->wallet;
        if (!$wallet) return;

        DB::transaction(function () use ($wallet, $payment) {

            // التراجع عن العملية السابقة إذا كانت مكتملة
            if ($payment->getOriginal('status') === 'completed') {
                switch ($payment->getOriginal('type')) {
                    case 'deposit':
                        $wallet->decrement('balance', $payment->getOriginal('amount'));
                        break;
                    case 'withdrawal':
                        $wallet->increment('balance', $payment->getOriginal('amount'));
                        break;
                }
            }

            // تنفيذ العملية الجديدة إذا مكتملة
            $this->processPayment($payment);
        });
    }

    /**
     * التراجع عن العملية عند الحذف
     */
    protected function revertPayment(Payment $payment)
    {
        $wallet = $payment->wallet;
        if (!$wallet) return;

        if ($payment->status !== 'completed') return;

        DB::transaction(function () use ($wallet, $payment) {
            switch ($payment->type) {
                case 'deposit':
                    $wallet->decrement('balance', $payment->amount);
                    break;
                case 'withdrawal':
                    $wallet->increment('balance', $payment->amount);
                    break;
            }
        });
    }

    /**
     * تسجيل Transaction لكل عملية
     */
    protected function createTransaction(Wallet $wallet, Payment $payment, string $type)
    {
        Transaction::create([
            'amount'         => $payment->amount,
            'uuid'           => (string) Str::uuid(),
            'type'           => $type, // debit أو credit
            'wallet_id'      => $wallet->id,
            'status'         => 'approved',
            'reference_type' => get_class($payment),
            'reference_id'   => $payment->id,
            'balance_after'  => $wallet->balance,
            'notes'          => $payment->notes ?? ($type === 'credit' ? 'إيداع' : 'سحب'),
        ]);
    }
}
