<?php

namespace App\Filament\Widgets;

use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class UsersChart extends ApexChartWidget
{
    protected static ?string $chartId = 'usersChart';
    protected static ?string $heading = 'نمو العملاء شهرياً';

    protected function getOptions(): array
    {
        $data = $this->getChartData();
        $months = $this->getMonthNames();

        return [
            'chart' => [
                'type' => 'line',
                'height' => 300,
                'animations' => [
                    'enabled' => true,
                    'speed' => 800,
                ],
                'toolbar' => [
                    'show' => true,
                ],
            ],
            'series' => [
                [
                    'name' => 'عدد العملاء',
                    'data' => array_values($data),
                ],
            ],
            'xaxis' => [
                'categories' => $months,
            ],
            'stroke' => [
                'curve' => 'smooth',
            ],
            'dataLabels' => [
                'enabled' => false,
            ],
            'colors' => ['#3b82f6'],
            'tooltip' => [
                'y' => [
                    'formatter' => 'function(value) { return Math.round(value) + " عميل"; }',
                ],
            ],
        ];
    }

  private function getChartData(): array
{
    $currentYear = Carbon::now()->year;

    return Cache::remember('users_chart_data_' . $currentYear, 3600, function () use ($currentYear) {
        // جلب عدد المستخدمين لكل شهر للسنة الحالية
        $data = User::query()
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        return $this->fillMissingMonths($data);
    });
}



    private function fillMissingMonths(array $data): array
    {
        $filledData = [];
        for ($month = 1; $month <= 12; $month++) {
            $filledData[$month] = intval($data[$month] ?? 0);
        }
        return $filledData;
    }

    private function getMonthNames(): array
    {
        return [
            'يناير','فبراير','مارس','أبريل','مايو','يونيو',
            'يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر',
        ];
    }

    public static function invalidateCache(): void
    {
        Cache::forget('users_chart_data_' . Carbon::now()->year);
    }
}
