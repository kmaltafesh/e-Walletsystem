<?php

namespace App\Models;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use OwenIt\Auditing\Contracts\Auditable;

class Transfer extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    // ----------------------------------------------------------------------
    // الخصائص
    // ----------------------------------------------------------------------

    protected $fillable = [
        'sender_wallet_id',
        'receiver_wallet_id',
        'amount',
        'status',
        'note',
        'processed_at', // تم إضافة الحقل الجديد لوقت المعالجة
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'processed_at' => 'datetime', // إضافة نوع البيانات ليتعامل Laravel معه ككائن تاريخ
    ];

    // ----------------------------------------------------------------------
    // العلاقات
    // ----------------------------------------------------------------------

    /**
     * علاقة: المحفظة المرسلة
     */
    public function senderWallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class, 'sender_wallet_id');
    }

    /**
     * علاقة: المحفظة المستقبلة
     */
    public function receiverWallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class, 'receiver_wallet_id');
    }

    /**
     * علاقة: السجلات المالية المرتبطة بالتحويل
     */
    public function transactions(): MorphMany
    {
        return $this->morphMany(Transaction::class, 'reference');
    }
}