<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;
    //
       protected $fillable = [
        'user_id', 'name', 'amount', 'category', 'is_paid', 'reference_code'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    protected static function booted()
{
    static::creating(function ($bill) {
        if (empty($bill->reference_code)) {
            $bill->reference_code = 'REF-' . strtoupper(uniqid());
        }
    });
}
}
