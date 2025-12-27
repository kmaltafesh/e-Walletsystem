<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use OwenIt\Auditing\Models\Audit;
use Spatie\Permission\Traits\HasRoles;

/**
 * @method bool hasRole(string $role)
 * @method bool hasAnyRole(array|string $roles)
 */
/**
 * @property \App\Models\Wallet $wallet
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\Bill[] $bills
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\Payment[] $payments
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\Topup[] $topups
 * @method \Illuminate\Database\Eloquent\Relations\HasMany bills()
 * @method \Illuminate\Database\Eloquent\Relations\HasMany payments()
 * @method \Illuminate\Database\Eloquent\Relations\HasMany topups()
 */
class User extends Authenticatable implements FilamentUser
{
    
    use HasApiTokens, HasFactory, Notifiable,HasRoles,TwoFactorAuthenticatable;

    /**
     * Attributes that are mass assignable.
     *
     * @var array<int,string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
    ];

    /**
     * Attributes hidden for serialization.
     *
     * @var array<int,string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Attribute casting.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // علاقات المستخدم

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function topups()
    {
    return $this->hasManyThrough(
        Topup::class,
        Wallet::class,
        'user_id',   // FK في جدول wallets
        'wallet_id', // FK في جدول topups
        'id',        // PK في users
        'id'         // PK في wallets
    );    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }
public function transactions()
{
    return $this->hasManyThrough(Transaction::class, Wallet::class, 'user_id', 'wallet_id', 'id', 'id');
}
    public function audits()
    {
        return $this->hasMany(Audit::class, 'user_id'); // عمود user_id
    }

    // دوال Roles

    public function isAgent(): bool
    {
        return $this->hasRole('agent');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }
    //  public function canAccessPanel(Panel $panel): bool
    // {
    //     return in_array($this->type, ['admin', 'agent']);
    // }

    // دوال مساعدة

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }
 /**
     * علاقة المستخدم مع الجلسات (Sessions)
     * تتيح لك الوصول إلى جميع الأجهزة التي سجل منها المستخدم دخوله حالياً
     */
  
    
    /**
     * FilamentUser: من يمكنه الوصول للوحة التحكم.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasAnyRole(['admin', 'agent']);
    }
}
