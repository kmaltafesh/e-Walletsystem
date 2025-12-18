<?php

namespace App\Observers;

use App\Models\Transfer;
use App\Models\Transaction;
use App\Services\AiFinancialService;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransferObserver
{
    protected $aiService;

    /**
     * حقن خدمة الذكاء المالي.
     */
    public function __construct(AiFinancialService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * التعامل مع حدث الإنشاء (لضمان المعالجة إذا تم إنشاء التحويل كـ 'completed' مباشرة).
     */
    public function created(Transfer $transfer): void
    {
        // يتم معالجة التحويل إذا كانت حالته 'completed' مباشرة
        if ($transfer->status === 'completed' && !$transfer->processed_at) {
            $this->processTransfer($transfer);
        }
    }

    /**
     * التعامل مع حدث التحديث.
     */
    public function updated(Transfer $transfer): void
    {
        // يجب أن نتحقق من أن الحالة تغيرت إلى 'completed'
        if ($transfer->isDirty('status') && $transfer->status === 'completed') {
            $this->processTransfer($transfer);
        }
    }

    /**
     * المنطق الموحد لتحليل المخاطر ومعالجة التحويل.
     */
    protected function processTransfer(Transfer $transfer): void
    {
        // منع المعالجة المزدوجة
        if ($transfer->processed_at) {
            return;
        }
        
        // التحميل المسبق للعلاقات المطلوبة
        $transfer->loadMissing(['senderWallet.user', 'receiverWallet.user']);
        
        // التحقق من وجود المحافظ والمستخدمين
        if (!$transfer->senderWallet || !$transfer->receiverWallet || !$transfer->senderWallet->user || !$transfer->receiverWallet->user) {
             // يمكن تسجيل هذا كخطأ في السجلات
             return;
        }

        // 1. تحليل المخاطر باستخدام AI Service
        $riskScore = $this->aiService->analyzeTransactionRisk(
            $transfer->senderWallet->user, 
            $transfer->amount, 
            'debit'
        );

        // 2. اتخاذ قرار التعليق إذا كانت المخاطر عالية
        if ($riskScore >= 80) {
            // إيقاف العملية وتغيير حالتها للمراجعة
            // نستخدم updateQuietly لتجنب إطلاق حدث التحديث مرة أخرى والدخول في حلقة لا نهائية
            $transfer->updateQuietly([
                'status' => 'flagged_for_review',
                'note' => $transfer->note . ' | تم تعليق العملية للاشتباه بالاحتيال (Risk: ' . $riskScore . '%)'
            ]);
            
            // إرسال تنبيه للمدير
            Notification::make()
                ->title('تحذير أمني: عملية مشبوهة')
                ->body("التحويل رقم {$transfer->id} للمستخدم {$transfer->senderWallet->user->name} مشبوه بدرجة {$riskScore}%. يجب المراجعة الفورية.")
                ->danger()
                ->sendToDatabase(\App\Models\User::role('admin')->get());
                
            return; // إيقاف التنفيذ
        }
        
        // 3. تنفيذ العمليات المالية إذا كانت المخاطر مقبولة
        $this->executeFinancialTransaction($transfer);
    }
    
    /**
     * تنفيذ الحركة المالية في قاعدة البيانات داخل معاملة.
     */
    protected function executeFinancialTransaction(Transfer $transfer): void
    {
        $senderWallet = $transfer->senderWallet;
        $receiverWallet = $transfer->receiverWallet;
        $amount = $transfer->amount;

        try {
            DB::transaction(function () use ($transfer, $senderWallet, $receiverWallet, $amount) {

                // أ. خصم من المرسل (مع فحص الرصيد الذري)
                $updated = $senderWallet->newQuery()
                    ->where('id', $senderWallet->id)
                    ->where('balance', '>=', $amount)
                    ->decrement('balance', $amount);

                if ($updated === 0) {
                    throw new \Exception("Insufficient balance");
                }

                $senderWallet->refresh();

                // ب. إضافة للمستقبل
                $receiverWallet->increment('balance', $amount);
                $receiverWallet->refresh();

                // ج. سجل المرسل (Debit)
                Transaction::create([
                    'amount'          => $amount,
                    'uuid'            => (string) Str::uuid(),
                    'type'            => 'debit',
                    'wallet_id'       => $senderWallet->id,
                    'status'          => 'approved',
                    'reference_type'  => get_class($transfer),
                    'reference_id'    => $transfer->id,
                    'balance_after'   => $senderWallet->balance,
                    'notes'           => 'تحويل صادر إلى ' . $receiverWallet->user->name,
                ]);

                // د. سجل المستقبل (Credit)
                Transaction::create([
                    'amount'          => $amount,
                    'uuid'            => (string) Str::uuid(),
                    'type'            => 'credit',
                    'wallet_id'       => $receiverWallet->id,
                    'status'          => 'approved',
                    'reference_type'  => get_class($transfer),
                    'reference_id'    => $transfer->id,
                    'balance_after'   => $receiverWallet->balance,
                    'notes'           => 'تحويل وارد من ' . $senderWallet->user->name,
                ]);

                // هـ. وضع علامة أن التحويل تمت معالجته (بصمت)
                $transfer->updateQuietly(['processed_at' => now()]);
            });
        } catch (\Exception $e) {
            // في حالة الفشل، نحدث الحالة إلى failed
            $transfer->updateQuietly([
                'status' => 'failed',
                'note'   => $transfer->note . " | Error: " . $e->getMessage(),
            ]);
            // يمكن إرسال تنبيه للمسؤول في حالة الخطأ الداخلي
        }
    }
}