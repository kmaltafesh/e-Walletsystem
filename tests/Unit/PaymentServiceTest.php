<?php
// tests/Unit/PaymentServiceTest.php

namespace Tests\Unit;


use App\Models\Bill;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    use RefreshDatabase; // لتنظيف قاعدة البيانات بين الاختبارات

    protected User $user;
    protected Wallet $userWallet;
    protected Bill $bill;
    protected float $initialBalance = 1000.00;
    protected float $paymentAmount = 300.00;

    public function setUp(): void
    {
        parent::setUp();
        
        // إنشاء مستخدم ومحفظة برصيد ابتدائي
        $this->user = User::factory()->create();
        $this->userWallet = Wallet::factory()->create([
            'user_id' => $this->user->id,
            'balance' => $this->initialBalance,
        ]);
        
        // إنشاء فاتورة وهمية للدفع
        $this->bill = Bill::factory()->create([
            'name' => 'Electricity Bill',
            'reference_code' => 'TEST12345',
        ]);
    }

    /**
     * اختبار مسار النجاح: يتم خصم الرصيد بنجاح وتسجيل السجلات
     */
    public function test_successful_payment_updates_balance_and_creates_records()
    {
        $paymentService = new PaymentService();
        $expectedBalance = $this->initialBalance - $this->paymentAmount;

        // 1. تنفيذ الخدمة
        $payment = $paymentService->processPayment(
            $this->user, 
            $this->bill, 
            $this->paymentAmount
        );

        // 2. تحديث المحفظة والتحقق من الأرصدة
        $this->userWallet->refresh();
        $this->assertEquals($expectedBalance, $this->userWallet->balance);

        // 3. التحقق من سجل الدفع (يجب أن يكون 'completed')
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'completed',
        ]);
        
        // 4. التحقق من سجل المعاملة (Transaction)
        $this->assertDatabaseHas('transactions', [
            'wallet_id' => $this->userWallet->id,
            'amount' => -$this->paymentAmount,
            'balance_after' => $expectedBalance,
            'type' => 'bill_payment',
            'reference_type' => Payment::class,
            'reference_id' => $payment->id,
        ]);
    }

    /**
     * اختبار مسار الفشل: الرصيد غير كافٍ
     */
    public function test_payment_fails_if_insufficient_balance()
    {
        $largeAmount = 2000.00; // أكبر من الرصيد الابتدائي (1000)
        $paymentService = new PaymentService();

        // 1. نتوقع حدوث استثناء
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("رصيد المحفظة غير كافٍ.");

        try {
            $paymentService->processPayment(
                $this->user, 
                $this->bill, 
                $largeAmount
            );
        } finally {
            // 2. التحقق من أن الأرصدة لم تتغير (بسبب DB::transaction)
            $this->userWallet->refresh();
            $this->assertEquals($this->initialBalance, $this->userWallet->balance); 
            
            // 3. التحقق من عدم إنشاء أي سجلات (Rollback)
            $this->assertDatabaseCount('payments', 0);
            $this->assertDatabaseCount('transactions', 0);
        }
    }

    /**
     * اختبار مسار الفشل: فشل الاتصال بنظام الفوترة الخارجي
     */
    public function test_payment_fails_if_biller_api_returns_failure()
    {
        // 1. إنشاء Mock لـ PaymentService والتحكم في نتيجة callBillerApi
        $paymentService = $this->getMockBuilder(PaymentService::class)
                               ->onlyMethods(['callBillerApi'])
                               ->getMock();

        // تحديد نتيجة الفشل للدالة الوهمية
        $paymentService->expects($this->once())
                       ->method('callBillerApi')
                       ->willReturn([
                           'status' => 'failed', 
                           'ref' => 'FAILREF123', 
                           'error' => 'Timeout Error'
                       ]);

        // 2. نتوقع حدوث استثناء بسبب فشل الاتصال
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("فشل الاتصال بنظام الفوترة: Timeout Error");
        
        // سنحتاج لمعرفة الـ ID الخاص بسجل الدفع المبدئي الذي تم إنشاؤه
        $initialPaymentCount = Payment::count();

        try {
            // 3. تنفيذ الخدمة الوهمية
            $paymentService->processPayment(
                $this->user, 
                $this->bill, 
                $this->paymentAmount
            );
        } finally {
            // 4. التحقق من التراجع (Rollback)
            $this->userWallet->refresh();
            $this->assertEquals($this->initialBalance, $this->userWallet->balance); // لم يتم الخصم
            $this->assertDatabaseCount('payments', $initialPaymentCount); // لا سجل دفع جديد بعد التراجع
            $this->assertDatabaseCount('transactions', 0); // لا سجل حركة جديد
            
            // ملاحظة: يتم حذف سجل الدفع المؤقت بالكامل بسبب الـ rollback الناجم عن الاستثناء
        }
    }
}