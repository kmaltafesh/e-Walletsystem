<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert extends Component
{
    // 1. تحديد الخصائص العامة
    public string $type;
    public string $message;
    public ?string $icon; // إضافة الأيقونة اختياريًا

    /**
     * إنشاء مثيل جديد للمكون.
     */
    public function __construct(string $type = 'info', string $message = '', ?string $icon = null)
    {
        // 2. تعيين القيم الممررة إلى الخصائص
        $this->type = $type;
        $this->message = $message;
        $this->icon = $icon;
    }

    /**
     * الحصول على المنظر / المحتويات التي تمثل المكون.
     */
    public function render(): View|Closure|string
    {
        return view('components.alert');
    }
}