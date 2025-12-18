<x-filament::page>
    {{-- 🔒 صفحة المصادقة الثنائية (Two-Factor Authentication) --}}
    <div class="max-w-3xl mx-auto space-y-6">

        {{-- العنوان الرئيسي --}}
        <h2 class="text-3xl font-extrabold text-center text-gray-900 dark:text-white">
            <x-filament::icon icon="heroicon-o-shield-check" class="w-8 h-8 inline-block align-middle me-2 text-primary-500" />
            المصادقة الثنائية (2FA)
        </h2>

        ---

        {{-- 🟢 عرض حالة التفعيل الحالية ورسالة بناءً على حالة المستخدم --}}
        @if ($user->two_factor_secret)
            <x-filament::section icon="heroicon-o-lock-closed" icon-color="success">
                <x-slot name="heading">
                    ✅ المصادقة الثنائية مفعلة
                </x-slot>

                <p class="text-md text-gray-700 dark:text-gray-300">
                    لحسابك حماية إضافية. يرجى مراجعة أكواد الاسترداد أدناه.
                </p>

                {{-- عرض أكواد الاسترداد --}}
                <h4 class="text-lg font-bold mt-6 mb-3 text-gray-800 dark:text-gray-200 flex items-center">
                    <x-filament::icon icon="heroicon-o-key" class="w-5 h-5 me-2 text-warning-500" />
                    أكواد الاسترداد (Recovery Codes)
                </h4>
                <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl border border-gray-200 dark:border-gray-700">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center font-mono text-base font-semibold text-gray-900 dark:text-gray-100">
                        @foreach ($recoveryCodes as $code)
                            <div class="p-2 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                                {{ $code }}
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- الأزرار الخاصة بحالة التفعيل --}}
                <div class="flex flex-wrap gap-4 mt-6">
                    {{-- 📄 نسخ الأكواد --}}
                    <x-filament::button color="primary" icon="heroicon-o-clipboard-document"
                        x-data="{
                            copy() {
                                navigator.clipboard.writeText(@json($recoveryCodes).join('\n'));
                                $dispatch('filament-notify', {
                                    title: 'تم النسخ بنجاح!',
                                    body: 'تم نسخ جميع الأكواد إلى الحافظة.',
                                    color: 'success',
                                    icon: 'heroicon-o-check-circle',
                                });
                            }
                        }"
                        x-on:click="copy()"
                    >
                        نسخ الأكواد
                    </x-filament::button>

                    {{-- 🔄 إعادة إنشاء الأكواد --}}
                    <x-filament::button wire:click="regenerateRecoveryCodes" color="warning" icon="heroicon-o-arrow-path">
                        إعادة إنشاء الأكواد
                    </x-filament::button>

                    {{-- 🛑 تعطيل المصادقة الثنائية --}}
                    <x-filament::button wire:click="disable2FA" color="danger" icon="heroicon-o-x-circle"
                        :outlined="true"
                    >
                        تعطيل المصادقة الثنائية
                    </x-filament::button>
                </div>
            </x-filament::section>

        @else
            {{-- 🔴 عرض QR Code عند عدم التفعيل --}}
            <x-filament::section icon="heroicon-o-exclamation-triangle" icon-color="warning">
                <x-slot name="heading">
                    ⚠️ المصادقة الثنائية غير مفعلة
                </x-slot>

                <p class="text-md text-gray-700 dark:text-gray-300 mb-6">
                    قم بتفعيل المصادقة الثنائية لإضافة طبقة أمان ثانية لحسابك.
                </p>

                {{-- منطقة QR Code --}}
                <div class="p-6 bg-white dark:bg-gray-800 rounded-lg border border-gray-300 dark:border-gray-700 shadow-md space-y-4">
                    <h4 class="text-lg font-bold text-gray-800 dark:text-gray-200 flex items-center">
                        <x-filament::icon icon="heroicon-o-qr-code" class="w-5 h-5 me-2 text-info-500" />
                        خطوات التفعيل:
                    </h4>
                    <ol class="list-decimal list-inside space-y-2 text-gray-600 dark:text-gray-400 ms-2">
                        <li>
                            استخدم تطبيق مصادقة (مثل Google Authenticator أو Authy) لمسح رمز QR أدناه.
                        </li>
                        <li>
                            بعد المسح، سيظهر رمز مكون من 6 أرقام في التطبيق.
                        </li>
                        <li>
                            اضغط على زر **"تفعيل المصادقة الثنائية"** لإكمال العملية.
                        </li>
                    </ol>

                    <div class="flex justify-center my-6">
                        {{-- {!! $qrCodeUrl !!} يفترض أن يكون هذا هو الـ SVG لرمز QR --}}
                        <div class="p-2 bg-white rounded-lg border border-gray-300 shadow-lg">
                            {!! $qrCodeUrl !!}
                        </div>
                    </div>

                    {{-- زر التفعيل --}}
                    <x-filament::button color="success" wire:click="enable2FA" class="w-full" icon="heroicon-o-check-circle">
                        تفعيل المصادقة الثنائية
                    </x-filament::button>
                </div>

            </x-filament::section>
        @endif

        ---
        
        {{-- 💡 ملاحظة إضافية --}}
        <div class="p-4 bg-primary-50 dark:bg-primary-900/20 rounded-xl text-sm text-primary-700 dark:text-primary-300 border border-primary-200 dark:border-primary-900">
            <p class="flex items-start">
                <x-filament::icon icon="heroicon-o-information-circle" class="w-5 h-5 flex-shrink-0 me-2 mt-0.5" />
                <span>
                    **ما هي المصادقة الثنائية؟** تضيف المصادقة الثنائية طبقة أمان إضافية تتطلب شيئين لتسجيل الدخول: كلمة المرور الخاصة بك ورمز مؤقت يتم إنشاؤه بواسطة تطبيق المصادقة على هاتفك.
                </span>
            </p>
        </div>

    </div>

</x-filament::page>