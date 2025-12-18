<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TransactionResource;
use App\Http\Resources\WalletResource;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    /**
     * عرض تفاصيل المحفظة والرصيد
     */
    public function show(Request $request)
    {
        $wallet = $request->user()->wallet;
        
        if (!$wallet) {
            return response()->json(['message' => 'لا توجد محفظة لهذا المستخدم'], 404);
        }

        return new WalletResource($wallet);
    }

    /**
     * سجل المعاملات
     */
    public function transactions(Request $request)
    {
        $wallet = $request->user()->wallet;

        if (!$wallet) {
            return response()->json(['message' => 'لا توجد محفظة'], 404);
        }

        // استخدام النطاق (Scope) الذي أنشأناه سابقاً في الموديل
        $transactions = $wallet->transactions() // أو scopeAllTransactions إذا استخدمت التعديل السابق
            ->orderByDesc('created_at')
            ->paginate(10);

        return TransactionResource::collection($transactions);
    }
}