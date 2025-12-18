<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Support\Str;

class Transaction extends Model implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'wallet_id',
        'amount',
        'balance_after',
        'type',               // bill_payment, topup, transfer
        'reference_type',
        'reference_id',
        'status',
        'uuid',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'amount' => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    // توليد UUID تلقائياً
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            if (empty($transaction->uuid)) {
                $transaction->uuid = (string) Str::uuid();
            }
        });
    }

    // علاقة المحفظة
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    // علاقة Polymorphic
    public function reference()
    {
        return $this->morphTo();
    }
}
