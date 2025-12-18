<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransferController extends Controller
{
    /**
     * تحويل الأموال
     */
    public function send(Request $request)
    {
        // 1. التحقق من المدخلات
        $validated = $request->validate([
            'receiver_phone' => 'required|string|exists:users,phone',
            'amount' => 'required|numeric|min:0.01|max:999999',
            'note' => 'nullable|string|max:255',
        ], [
            'receiver_phone.required' => 'رقم الهاتف مطلوب',
            'receiver_phone.exists' => 'رقم الهاتف غير موجود',
            'amount.required' => 'المبلغ مطلوب',
            'amount.min' => 'المبلغ يجب أن يكون أكبر من 0',
            'amount.max' => 'المبلغ يتجاوز الحد الأقصى',
        ]);

        $sender = $request->user();
        
        // 2. منع التحويل للنفس
        if ($sender->phone === $validated['receiver_phone']) {
            return response()->json([
                'message' => 'لا يمكنك التحويل لنفسك',
                'status' => 'error'
            ], 422);
        }

        // 3. التحقق من وجود محفظة المرسل
        $senderWallet = $sender->wallet;
        if (!$senderWallet) {
            return response()->json([
                'message' => 'لا تملك محفظة مفعلة',
                'status' => 'error'
            ], 422);
        }

        // 4. التحقق من الرصيد
        if ($senderWallet->balance < $validated['amount']) {
            return response()->json([
                'message' => 'الرصيد غير كافٍ',
                'status' => 'error',
                'balance' => $senderWallet->balance
            ], 422);
        }

        // 5. العثور على المستقبل والتحقق من محفظته
        $receiver = User::where('phone', $validated['receiver_phone'])->first();
        if (!$receiver) {
            return response()->json([
                'message' => 'المستقبل غير موجود',
                'status' => 'error'
            ], 422);
        }

        $receiverWallet = $receiver->wallet;
        if (!$receiverWallet) {
            return response()->json([
                'message' => 'المستقبل لا يملك محفظة مفعلة',
                'status' => 'error'
            ], 422);
        }

        // 6. استخدام Transaction لضمان سلامة العملية
        try {
            DB::beginTransaction();

            // قفل المحافظ منعاً للتزامن
            $senderWalletLocked = Wallet::lockForUpdate()->find($senderWallet->id);
            $receiverWalletLocked = Wallet::lockForUpdate()->find($receiverWallet->id);

            // التحقق النهائي من الرصيد بعد القفل
            if ($senderWalletLocked->balance < $validated['amount']) {
                DB::rollBack();
                return response()->json([
                    'message' => 'الرصيد غير كافٍ (تم استخدام الرصيد من قبل عملية أخرى)',
                    'status' => 'error'
                ], 422);
            }

            // إنشاء سجل التحويل
            $transfer = Transfer::create([
                'sender_wallet_id' => $senderWalletLocked->id,
                'receiver_wallet_id' => $receiverWalletLocked->id,
                'amount' => $validated['amount'],
                'status' => 'pending',
                'note' => $validated['note'] ?? null,
                'reference' => $this->generateReference(),
            ]);

            // تحديث رصيد المرسل
            $senderWalletLocked->decrement('balance', $validated['amount']);

            // تحديث رصيد المستقبل
            $receiverWalletLocked->increment('balance', $validated['amount']);

            // تحديث حالة التحويل للمكتمل
            $transfer->update(['status' => 'completed']);

            // تسجيل العملية
            Log::info('Transfer Completed', [
                'transfer_id' => $transfer->id,
                'sender_id' => $sender->id,
                'receiver_id' => $receiver->id,
                'amount' => $validated['amount']
            ]);

            DB::commit();

            return response()->json([
                'message' => 'تم التحويل بنجاح',
                'status' => 'success',
                'data' => [
                    'transfer_id' => $transfer->id,
                    'reference' => $transfer->reference,
                    'amount' => $transfer->amount,
                    'receiver_name' => $receiver->name,
                    'receiver_phone' => $receiver->phone,
                    'new_balance' => $senderWalletLocked->fresh()->balance,
                    'timestamp' => $transfer->created_at,
                ]
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Transfer Failed', [
                'sender_id' => $sender->id,
                'receiver_phone' => $validated['receiver_phone'],
                'amount' => $validated['amount'],
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'حدث خطأ أثناء معالجة التحويل',
                'status' => 'error',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * الحصول على سجل التحويلات
     */
    public function history(Request $request)
    {
        $user = $request->user();
        $wallet = $user->wallet;

        if (!$wallet) {
            return response()->json([
                'message' => 'لا توجد محفظة',
                'status' => 'error'
            ], 422);
        }

        $transfers = Transfer::where('sender_wallet_id', $wallet->id)
            ->orWhere('receiver_wallet_id', $wallet->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json([
            'message' => 'سجل التحويلات',
            'status' => 'success',
            'data' => $transfers
        ]);
    }

    /**
     * الحصول على تفاصيل تحويل محدد
     */
    public function show($transferId)
    {
        $user = auth()->user();
        $transfer = Transfer::find($transferId);

        if (!$transfer) {
            return response()->json([
                'message' => 'التحويل غير موجود',
                'status' => 'error'
            ], 404);
        }

        // التحقق من أن المستخدم هو المرسل أو المستقبل
        if ($transfer->sender->user->id !== $user->id && 
            $transfer->receiver->user->id !== $user->id) {
            return response()->json([
                'message' => 'ليس لديك صلاحية عرض هذا التحويل',
                'status' => 'error'
            ], 403);
        }

        return response()->json([
            'message' => 'تفاصيل التحويل',
            'status' => 'success',
            'data' => $transfer
        ]);
    }

    /**
     * توليد مرجع فريد للتحويل
     */
    private function generateReference()
    {
        return 'TRF-' . date('YmdHis') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
    }
}