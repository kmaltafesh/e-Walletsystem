<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use \OwenIt\Auditing\Auditable;

use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class Wallet extends Model implements AuditableContract
{
    use HasFactory;
    use Auditable;
    // يجب إضافة 'uuid' هنا إذا كنت تقوم بتعبئته عبر Form
    protected $fillable = [
        'user_id',
        'balance',
        'currency',
        'status',
        'uuid', // إضافة UUID لضمان السماح بالتعبئة الجماعية إذا لزم الأمر
    ];
    
    // ----------------------------------------------------------------------
    // العلاقات
    // ----------------------------------------------------------------------
    
    // علاقة: المحفظة تنتمي لمستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // علاقة: المحفظة كمصدر للمعاملات (التحويلات الصادرة)
    public function transactionsFrom(): HasMany
    {
        return $this->hasMany(Transaction::class, 'wallet_id_from');
    }

    // علاقة: المحفظة كوجهة للمعاملات (التحويلات الواردة)
    public function transactionsTo(): HasMany
    {
        return $this->hasMany(Transaction::class, 'wallet_id_to');
    }
public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'wallet_id');
    }

    /**
     * نطاق (Scope) للحصول على جميع المعاملات المرتبطة بالمحفظة (واردة وصادرة).
     */
    public function scopeAllTransactions(Builder $query): Builder
    {
        return $query
            ->where('wallet_id_from', $this->id)
            ->orWhere('wallet_id_to', $this->id)
            ->orderByDesc('created_at');
    }
    protected static function booted()
{
    static::creating(function ($wallet) {
        if (!$wallet->uuid) {
            $wallet->uuid = (string) \Illuminate\Support\Str::uuid();
        }
    });
}

    
}