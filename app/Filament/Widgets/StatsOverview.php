<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Payment;
use App\Models\Topup;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StatsOverview extends BaseWidget
{
    protected static ?string $pollingInterval = '60s';
    protected static ?int $sort = 1;
    protected static bool $isLazy = false;

    /**
     * الحصول على الإحصائيات الرئيسية
     */
    protected function getStats(): array
    {
        // تخزين مؤقت للبيانات (3 دقائق)
        $stats = Cache::remember('dashboard_stats_v2', 180, function () {
            return [
                'users' => $this->getUserStats(),
                'wallets' => $this->getWalletStats(),
                'payments' => $this->getPaymentStats(),
                'topups' => $this->getTopupStats(),
            ];
        });

        return array_merge(
            $this->buildUserStats($stats['users']),
            $this->buildWalletStats($stats['wallets']),
            $this->buildPaymentStats($stats['payments'], $stats['topups'])
        );
    }

    /**
     * 👥 إحصائيات المستخدمين (محسّنة)
     */
    private function getUserStats(): array
    {
        $today = now();
        $weekStart = $today->copy()->startOfWeek();
        $lastWeekStart = $weekStart->copy()->subWeek();
        $lastWeekEnd = $lastWeekStart->copy()->endOfWeek();

        // استعلام واحد محسّن
        $stats = User::selectRaw('
            COUNT(*) as total_users,
            COUNT(CASE WHEN created_at >= ? THEN 1 END) as users_this_week,
            COUNT(CASE WHEN created_at >= ? AND created_at <= ? THEN 1 END) as users_last_week,
            COUNT(CASE WHEN DATE(created_at) = ? THEN 1 END) as users_today
        ', [
            $weekStart,
            $lastWeekStart,
            $lastWeekEnd,
            $today->format('Y-m-d')
        ])->first();

        $totalUsers = $stats->total_users;
        $newUsersThisWeek = $stats->users_this_week;
        $usersLastWeek = $stats->users_last_week;
        $usersToday = $stats->users_today;

        // حساب معدل النمو
        $userGrowth = $usersLastWeek > 0
            ? round((($newUsersThisWeek - $usersLastWeek) / $usersLastWeek) * 100, 1)
            : 0;

        return compact(
            'totalUsers',
            'newUsersThisWeek',
            'usersLastWeek',
            'usersToday',
            'userGrowth'
        );
    }

    /**
     * 💼 إحصائيات المحافظ (محسّنة)
     */
    private function getWalletStats(): array
{
    $today = now();
    $monthStart = $today->copy()->startOfMonth();

    $stats = Wallet::selectRaw('
        COUNT(*) as total_wallets,
        COUNT(CASE WHEN status = "active" THEN 1 END) as active_wallets,
        COUNT(CASE WHEN status != "active" OR status IS NULL THEN 1 END) as inactive_wallets,
        COALESCE(SUM(balance), 0) as total_balance,
        COALESCE(SUM(CASE WHEN balance > 0 THEN balance END), 0) as positive_balance,
        COALESCE(SUM(CASE WHEN balance < 0 THEN balance END), 0) as negative_balance,
        COUNT(CASE WHEN balance > 0 THEN 1 END) as wallets_with_balance,
        COUNT(CASE WHEN balance = 0 OR balance IS NULL THEN 1 END) as wallets_zero_balance,
        COUNT(CASE WHEN created_at >= ? THEN 1 END) as wallets_this_month
    ', [$monthStart])
    ->first();

    $totalWallets = $stats->total_wallets;
    $activeWallets = $stats->active_wallets;
    $inactiveWallets = $stats->inactive_wallets;
    $totalBalance = $stats->total_balance;
    $positiveBalance = $stats->positive_balance;
    $negativeBalance = $stats->negative_balance;
    $walletsWithBalance = $stats->wallets_with_balance;
    $walletsZeroBalance = $stats->wallets_zero_balance;
    $walletsThisMonth = $stats->wallets_this_month;

    $activePercentage = $totalWallets > 0 
        ? round(($activeWallets / $totalWallets) * 100, 1) 
        : 0;

    $inactivePercentage = $totalWallets > 0
        ? round(($inactiveWallets / $totalWallets) * 100, 1)
        : 0;

    $averageBalance = $totalWallets > 0 
        ? round($totalBalance / $totalWallets, 2) 
        : 0;

    return compact(
        'totalWallets',
        'activeWallets',
        'inactiveWallets',
        'totalBalance',
        'positiveBalance',
        'negativeBalance',
        'walletsWithBalance',
        'walletsZeroBalance',
        'walletsThisMonth',
        'activePercentage',
        'inactivePercentage',
        'averageBalance'
    );
}


    /**
     * 💳 إحصائيات المدفوعات (محسّنة)
     */
    private function getPaymentStats(): array
    {
        $today = now();
        $monthStart = $today->copy()->startOfMonth();
        $weekStart = $today->copy()->startOfWeek();

        $stats = Payment::selectRaw('
            COALESCE(SUM(amount), 0) as total_payments,
            COALESCE(SUM(CASE WHEN created_at >= ? THEN amount END), 0) as payments_this_month,
            COALESCE(SUM(CASE WHEN created_at >= ? THEN amount END), 0) as payments_this_week,
            COALESCE(SUM(CASE WHEN DATE(created_at) = ? THEN amount END), 0) as payments_today,
            COUNT(*) as payments_count,
            COUNT(CASE WHEN created_at >= ? THEN 1 END) as payments_count_month,
            COUNT(CASE WHEN status = "completed" THEN 1 END) as completed_count,
            COUNT(CASE WHEN status = "pending" THEN 1 END) as pending_count,
            COUNT(CASE WHEN status = "failed" THEN 1 END) as failed_count
        ', [
            $monthStart,
            $weekStart,
            $today->format('Y-m-d'),
            $monthStart
        ])
            ->first();

        // حساب متوسط قيمة العملية
        $averagePayment = $stats->payments_count > 0
            ? round($stats->total_payments / $stats->payments_count, 2)
            : 0;

        return [
            'totalPayments' => $stats->total_payments,
            'paymentsThisMonth' => $stats->payments_this_month,
            'paymentsThisWeek' => $stats->payments_this_week,
            'paymentsToday' => $stats->payments_today,
            'paymentsCount' => $stats->payments_count,
            'paymentsCountMonth' => $stats->payments_count_month,
            'completedCount' => $stats->completed_count,
            'pendingCount' => $stats->pending_count,
            'failedCount' => $stats->failed_count,
            'averagePayment' => $averagePayment,
        ];
    }

    /**
     * 💰 إحصائيات الشحن (محسّنة)
     */
    private function getTopupStats(): array
    {
        $today = now();
        $monthStart = $today->copy()->startOfMonth();
        $weekStart = $today->copy()->startOfWeek();

        $stats = Topup::selectRaw('
            COALESCE(SUM(amount), 0) as total_topups,
            COALESCE(SUM(CASE WHEN created_at >= ? THEN amount END), 0) as topups_this_month,
            COALESCE(SUM(CASE WHEN created_at >= ? THEN amount END), 0) as topups_this_week,
            COALESCE(SUM(CASE WHEN DATE(created_at) = ? THEN amount END), 0) as topups_today,
            COUNT(*) as topups_count,
            COUNT(CASE WHEN created_at >= ? THEN 1 END) as topups_count_month
        ', [
            $monthStart,
            $weekStart,
            $today->format('Y-m-d'),
            $monthStart
        ])
            ->first();

        // حساب متوسط قيمة الشحن
        $averageTopup = $stats->topups_count > 0
            ? round($stats->total_topups / $stats->topups_count, 2)
            : 0;

        return [
            'totalTopups' => $stats->total_topups,
            'topupsThisMonth' => $stats->topups_this_month,
            'topupsThisWeek' => $stats->topups_this_week,
            'topupsToday' => $stats->topups_today,
            'topupsCount' => $stats->topups_count,
            'topupsCountMonth' => $stats->topups_count_month,
            'averageTopup' => $averageTopup,
        ];
    }

    /**
     * بناء إحصائيات المستخدمين
     */
    private function buildUserStats(array $data): array
    {
        $growthIcon = $data['userGrowth'] >= 0 ? '↑' : '↓';
        $growthText = abs($data['userGrowth']);

        return [
            Stat::make('إجمالي المستخدمين', Number::format($data['totalUsers']))
                ->description(sprintf(
                    '%s %s اليوم • %s هذا الأسبوع',
                    $data['usersToday'] > 0 ? '🆕' : '📊',
                    Number::format($data['usersToday']),
                    Number::format($data['newUsersThisWeek'])
                ))
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->chart($this->getWeeklyUserData()),

            Stat::make('عملاء جدد هذا الأسبوع', Number::format($data['newUsersThisWeek']))
                ->description(sprintf(
                    '%s %s%% مقارنة بالأسبوع الماضي',
                    $growthIcon,
                    $growthText
                ))
                ->descriptionIcon($data['userGrowth'] >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($data['userGrowth'] >= 0 ? 'success' : 'danger')
                ->chart($this->getUserTrendData()),
        ];
    }

    /**
     * بناء إحصائيات المحافظ
     */
    private function buildWalletStats(array $data): array
    {
        return [
            Stat::make('إجمالي المحافظ', Number::format($data['totalWallets']))
                ->description(sprintf(
                    '🆕 %s محفظة جديدة هذا الشهر',
                    Number::format($data['walletsThisMonth'])
                ))
                ->descriptionIcon('heroicon-m-wallet')
                ->color('info')
                ->chart($this->getWalletActivityData()),

            Stat::make('المحافظ النشطة', Number::format($data['activeWallets']))
                ->description(sprintf(
                    '%s%% نشطة • %s غير نشطة',
                    $data['activePercentage'],
                    Number::format($data['inactiveWallets'])
                ))
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('إجمالي الأرصدة', Number::currency($data['totalBalance'], 'ILS', 'ar'))
                ->description(sprintf(
                    'متوسط: %s ILS • %s محفظة نشطة',
                    Number::format($data['averageBalance'], 2),
                    Number::format($data['walletsWithBalance'])
                ))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color($data['totalBalance'] > 0 ? 'success' : 'danger')
                ->extraAttributes([
                    'class' => 'bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900 dark:to-emerald-900',
                ]),

            Stat::make('محافظ بلا رصيد', Number::format($data['walletsZeroBalance']))
                ->description(sprintf(
                    '%s%% من إجمالي المحافظ',
                    $data['totalWallets'] > 0 ? round(($data['walletsZeroBalance'] / $data['totalWallets']) * 100, 1) : 0
                ))
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('warning'),
        ];
    }

    /**
     * بناء إحصائيات المدفوعات والشحن
     */
    private function buildPaymentStats(array $payments, array $topups): array
    {
        $netFlow = $topups['totalTopups'] - $payments['totalPayments'];
        $flowPercentage = $payments['totalPayments'] > 0
            ? round(($netFlow / $payments['totalPayments']) * 100, 1)
            : 0;

        // معدل نجاح العمليات
        $successRate = $payments['paymentsCount'] > 0
            ? round(($payments['completedCount'] / $payments['paymentsCount']) * 100, 1)
            : 0;

        return [
            Stat::make('المدفوعات الكلية', Number::currency($payments['totalPayments'], 'ILS', 'ar'))
                ->description(sprintf(
                    '%s هذا الشهر • %s عملية',
                    Number::currency($payments['paymentsThisMonth'], 'ILS', 'ar'),
                    Number::format($payments['paymentsCountMonth'])
                ))
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger')
                ->chart($this->getPaymentTrendData()),

            Stat::make('الشحن الكلي', Number::currency($topups['totalTopups'], 'ILS', 'ar'))
                ->description(sprintf(
                    '%s هذا الشهر • %s عملية',
                    Number::currency($topups['topupsThisMonth'], 'ILS', 'ar'),
                    Number::format($topups['topupsCountMonth'])
                ))
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart($this->getTopupTrendData()),

            Stat::make('صافي التدفق', Number::currency($netFlow, 'ILS', 'ar'))
                ->description(sprintf(
                    '%s %s%%',
                    $netFlow >= 0 ? '↑ إيجابي بنسبة' : '↓ سلبي بنسبة',
                    abs($flowPercentage)
                ))
                ->descriptionIcon($netFlow >= 0 ? 'heroicon-m-arrow-up' : 'heroicon-m-arrow-down')
                ->color($netFlow >= 0 ? 'success' : 'warning')
                ->extraAttributes([
                    'class' => $netFlow >= 0
                        ? 'bg-gradient-to-br from-green-50 to-teal-50 dark:from-green-900 dark:to-teal-900'
                        : 'bg-gradient-to-br from-yellow-50 to-orange-50 dark:from-yellow-900 dark:to-orange-900'
                ]),

            Stat::make('معدل النجاح', "{$successRate}%")
                ->description(sprintf(
                    '✅ %s مكتملة • ⏳ %s قيد الانتظار • ❌ %s فاشلة',
                    Number::format($payments['completedCount']),
                    Number::format($payments['pendingCount']),
                    Number::format($payments['failedCount'])
                ))
                ->descriptionIcon('heroicon-m-check-badge')
                ->color($successRate >= 90 ? 'success' : ($successRate >= 70 ? 'warning' : 'danger')),
        ];
    }

    /**
     * 📈 بيانات اتجاه المستخدمين (آخر 7 أيام)
     */
    private function getUserTrendData(): array
    {
        return $this->getDailyData(User::class, 'created_at', 7);
    }

    /**
     * 📊 بيانات المستخدمين الأسبوعية
     */
    private function getWeeklyUserData(): array
    {
        return $this->getDailyData(User::class, 'created_at', 7);
    }

    /**
     * 💼 بيانات نشاط المحافظ (آخر 7 أيام)
     */
    private function getWalletActivityData(): array
    {
        return $this->getDailyData(
            Wallet::where('status', true),
            'updated_at',
            7
        );
    }

    /**
     * 💳 بيانات اتجاه المدفوعات (آخر 7 أيام)
     */
    private function getPaymentTrendData(): array
    {
        return $this->getDailySum(Payment::class, 'amount', 'created_at', 7);
    }

    /**
     * 💰 بيانات اتجاه الشحن (آخر 7 أيام)
     */
    private function getTopupTrendData(): array
    {
        return $this->getDailySum(Topup::class, 'amount', 'created_at', 7);
    }

    /**
     * دالة مساعدة للحصول على البيانات اليومية (Count)
     */
    private function getDailyData($model, string $dateColumn, int $days): array
    {
        $startDate = now()->subDays($days - 1)->startOfDay();

        $query = is_string($model) ? $model::query() : $model;

        $data = $query
            ->selectRaw("DATE({$dateColumn}) as date, COUNT(*) as count")
            ->where($dateColumn, '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date');

        $result = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $result[] = $data[$date] ?? 0;
        }

        return $result;
    }

    /**
     * دالة مساعدة للحصول على البيانات اليومية (Sum)
     */
    private function getDailySum(string $model, string $sumColumn, string $dateColumn, int $days): array
    {
        $startDate = now()->subDays($days - 1)->startOfDay();

        $data = $model::selectRaw("DATE({$dateColumn}) as date, COALESCE(SUM({$sumColumn}), 0) as total")
            ->where($dateColumn, '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $result = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $result[] = $data[$date] ?? 0;
        }

        return $result;
    }

    /**
     * عدد الأعمدة في الشبكة (responsive)
     */
    protected function getColumns(): int
    {
        return 4;
    }
}
