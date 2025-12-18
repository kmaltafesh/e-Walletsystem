<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

// Models
use App\Models\Topup;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Payment;
use App\Models\Bill;
use App\Models\Audit;
use App\Models\Transaction;
use App\Models\RechargeTransaction;
use App\Models\RechargePoint;
use App\Models\Transfer;

// Policies
use App\Policies\TopupPolicy;
use App\Policies\UserPolicy;
use App\Policies\WalletPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\BillPolicy;
use App\Policies\AuditPolicy;
use App\Policies\BillsPolicy;
use App\Policies\PaymentsPolicy;
use App\Policies\TransactionPolicy;
use App\Policies\RechargeTransactionPolicy;
use App\Policies\RechargePointPolicy;
use App\Policies\RolePolicy;
use App\Policies\TransferPolicy;
use Spatie\Permission\Models\Role;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Topup::class               => TopupPolicy::class,
        Role::class                => RolePolicy::class,
        User::class                => UserPolicy::class,
        Wallet::class              => WalletPolicy::class,
        Payment::class             => PaymentsPolicy::class,
        Bill::class                => BillsPolicy::class,
                  AuditPolicy::class,
        Transaction::class         => TransactionPolicy::class,
        RechargeTransaction::class => RechargeTransactionPolicy::class,
        RechargePoint::class       => RechargePointPolicy::class,
        Transfer::class            => TransferPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
