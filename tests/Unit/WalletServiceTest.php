<?php
// tests/Unit/WalletServiceTest.php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Wallet;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletServiceTest extends TestCase
{
    // استخدام RefreshDatabase لضمان بيئة نظيفة لكل اختبار
    use RefreshDatabase;

    protected WalletService $walletService;
    protected User $sender;
    protected User $receiver;
    protected Wallet $senderWallet;
    protected Wallet $receiverWallet;

    public function setUp(): void
    {
        parent::setUp();
        $this->walletService = new WalletService();
        
        // إنشاء بيانات المستخدمين والمحافظ كبيانات أساسية (Seeding)
        $this->sender = User::factory()->create();
        $this->receiver = User::factory()->create();

        $this->senderWallet = Wallet::factory()->create([
            'user_id' => $this->sender->id,
            'balance' => 1000.00, // رصيد ابتدائي كافٍ
        ]);

        $this->receiverWallet = Wallet::factory()->create([
            'user_id' => $this->receiver->id,
            'balance' => 500.00,
        ]);
    } 
    public function test_successful_transfer_updates_balances_and_creates_three_records()
    {
        $amount = 250.00;
        
        // 1. تنفيذ الخدمة
        $transfer = $this->walletService->transfer(
            $this->senderWallet, 
            $this->receiverWallet, 
            $amount,
            'Test Transfer'
        );

        // 2. تحديث المحافظ من قاعدة البيانات لضمان قراءة البيانات المحدثة
        $this->senderWallet->refresh();
        $this->receiverWallet->refresh();
        
        // 3. التحقق من الأرصدة النهائية (Assert Balances)
        $this->assertEquals(750.00, $this->senderWallet->balance); // 1000 - 250 = 750
        $this->assertEquals(750.00, $this->receiverWallet->balance); // 500 + 250 = 750

        // 4. التحقق من السجلات التي تم إنشاؤها (Assert Database Records)
        
        // سجل واحد في جدول Transfers (الإيصال)
        $this->assertDatabaseCount('transfers', 1); 
        
        // سجلان في جدول Transactions (القيد المزدوج)
        $this->assertDatabaseCount('transactions', 2); 

        // 5. التحقق من سجل الخصم (Debit)
        $this->assertDatabaseHas('transactions', [
            'wallet_id' => $this->senderWallet->id,
            'amount' => -250.00, // قيمة سالبة (خصم)
            'balance_after' => 750.00,
            'type' => 'transfer_out',
            'reference_type' => \App\Models\Transfer::class,
            'reference_id' => $transfer->id,
        ]);

        // 6. التحقق من سجل الإضافة (Credit)
        $this->assertDatabaseHas('transactions', [
            'wallet_id' => $this->receiverWallet->id,
            'amount' => 250.00, // قيمة موجبة (إيداع)
            'balance_after' => 750.00,
            'type' => 'transfer_in',
            'reference_type' => \App\Models\Transfer::class,
            'reference_id' => $transfer->id,
        ]);
    }
    public function test_transfer_fails_if_insufficient_balance()
    {
        $amount = 1500.00; // مبلغ أكبر من الرصيد الابتدائي (1000)

        // يجب أن نتوقع حدوث استثناء
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("رصيد المحفظة غير كافٍ لإتمام العملية.");

        try {
            // تنفيذ الخدمة
            $this->walletService->transfer(
                $this->senderWallet, 
                $this->receiverWallet, 
                $amount, 
                'Failing Test'
            );
        } finally {
            // 1. التحقق من أن الأرصدة لم تتغير (Assert No Change)
            $this->senderWallet->refresh();
            $this->receiverWallet->refresh();

            $this->assertEquals(1000.00, $this->senderWallet->balance); // يجب أن يبقى كما هو
            $this->assertEquals(500.00, $this->receiverWallet->balance); // يجب أن يبقى كما هو

            // 2. التحقق من عدم إنشاء أي سجلات (Assert No Records)
            $this->assertDatabaseCount('transfers', 0);
            $this->assertDatabaseCount('transactions', 0);
        }
    }
}
