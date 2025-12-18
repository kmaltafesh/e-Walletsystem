<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use OwenIt\Auditing\Contracts\Auditable;

class Payment extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    // ----------------------------------------------------------------------
    // الخصائص
    // ----------------------------------------------------------------------

    protected $fillable = [
        'user_id',
        'bill_id',
        'wallet_id',       // مهم جداً وجوده بسبب علاقة belongsTo(Wallet)
        'amount',
        'type',
        'status',
        'reference_code',  // رقم مرجعي خارجي
    ];

    // ----------------------------------------------------------------------
    // العلاقات
    // ----------------------------------------------------------------------

    /**
     * العملية المالية المرتبطة بالدفع (morphOne)
     */
    public function transaction(): MorphOne
    {
        return $this->morphOne(Transaction::class, 'reference');
    }

    /**
     * علاقة: الدفع مرتبط بمستخدم
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * علاقة: الدفع مرتبط بالفاتورة
     */
    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }

    /**
     * علاقة: الدفع مرتبط بمحفظة
     */
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}
