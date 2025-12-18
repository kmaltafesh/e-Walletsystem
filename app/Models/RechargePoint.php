<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RechargePoint extends Model
{
    protected $fillable = [
        'name',
        'agent_id',
        'location',
        'code',
        'balance', // هذا الرصيد هو رصيد نقطة الشحن (الوكيل)
    ];

    // قد نحتاج لربط نقطة الشحن بمستخدم (وكيل/Agent)
    public function agent()
    {
        return $this->belongsTo(User::class, 'user_id'); 
    }
    
    // الوكيل يمكن أن يكون لديه العديد من عمليات الموافقة على الشحن
    public function rechargeTransactions()
    {
        return $this->hasMany(RechargeTransaction::class);
    }
}