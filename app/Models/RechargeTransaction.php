<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RechargeTransaction extends Model
{
    //
  
    protected $fillable = [
        'topup_id',
        'agent_id',
        'approved_amount',
        'status',
    ];

    public function topup()
    {
        return $this->belongsTo(Topup::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
    public function transaction()
    {
        // هذه الحركة هي الإضافة لرصيد المستخدم
        return $this->morphOne(Transaction::class, 'reference');
    }
}
