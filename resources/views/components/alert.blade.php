@props(['type' => 'info', 'message' => null])

{{-- تحديد الأنماط والأيقونات بناءً على النوع --}}
@php
    $colorClasses = [
        'success' => 'bg-green-100 border-green-400 text-green-700',
        'danger'  => 'bg-red-100 border-red-400 text-red-700',
        'warning' => 'bg-yellow-100 border-yellow-400 text-yellow-700',
        'info'    => 'bg-blue-100 border-blue-400 text-blue-700',
    ];

    $iconPaths = [
        'success' => '<svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>', // Check circle
        'danger'  => '<svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>', // X circle
        'warning' => '<svg class="w-6 h-6 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.473-1.652 1.626-2.946L13.376 4.054a1.8 1.8 0 00-2.752 0L3.376 17.054c-.847 1.294.106 2.946 1.626 2.946z" /></svg>', // Exclamation triangle
        'info'    => '<svg class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>', // Info circle
    ];

    // تحديد الأنماط الأساسية
    $defaultClasses = 'p-4 rounded-lg shadow-sm border flex items-start space-x-3 space-x-reverse';
    $finalClasses = $defaultClasses . ' ' . ($colorClasses[$type] ?? $colorClasses['info']);
    $finalIcon = $iconPaths[$type] ?? $iconPaths['info'];
@endphp

<div class="{{ $finalClasses }}" role="alert">
    {{-- الأيقونة --}}
    <div class="flex-shrink-0">
        {!! $finalIcon !!}
    </div>

    {{-- محتوى الرسالة --}}
    <div class="text-sm font-medium">
        {{-- عرض الرسالة الممررة كخاصية --}}
        @if ($message)
            <p>{{ $message }}</p>
        @endif
        
        {{-- عرض المحتوى الممرر كـ Slot (إذا لم يتم تمرير $message) --}}
        {{ $slot }} 
    </div>
</div>