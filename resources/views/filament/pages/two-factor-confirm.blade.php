<x-filament::page>
    <div class="max-w-xl mx-auto space-y-6">

        {{-- العنوان الرئيسي --}}
        <div class="text-center">
            <x-filament::icon 
                icon="heroicon-o-shield-check" 
                class="w-16 h-16 mx-auto mb-4 text-primary-500" 
            />
            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">
                تأكيد المصادقة الثنائية
            </h2>
        </div>

        {{-- القسم الرئيسي --}}
        <x-filament::section>
            <x-slot name="heading">
                إدخال رمز التحقق
            </x-slot>

            <p class="text-center text-gray-600 dark:text-gray-300 mb-6">
                أدخل <strong>رمز التحقق المؤقت</strong> من تطبيق المصادقة الخاص بك، أو استخدم أحد <strong>أكواد الاسترداد</strong>.
            </p>

            {{-- النموذج --}}
            <form wire:submit="confirm" class="space-y-6">
                {{ $this->form }}

                {{-- زر التأكيد --}}
                <div class="mt-6">
                    <x-filament::button
                        type="submit"
                        color="primary"
                        icon="heroicon-o-check-circle"
                        class="w-full"
                        size="lg"
                        wire:loading.attr="disabled"
                    >
                        <span wire:loading.remove wire:target="confirm">
                            تأكيد الدخول
                        </span>
                        <span wire:loading wire:target="confirm" class="flex items-center justify-center gap-2">
                            <x-filament::loading-indicator class="h-5 w-5" />
                            جاري التحقق...
                        </span>
                    </x-filament::button>
                </div>
            </form>

            {{-- ملاحظة إرشادية --}}
            <div class="flex gap-3 p-4 mt-6 rounded-lg bg-info-50 dark:bg-info-500/10 border border-info-200 dark:border-info-500/20">
                <div class="flex-shrink-0">
                    <x-filament::icon 
                        icon="heroicon-o-information-circle" 
                        class="w-5 h-5 text-info-600 dark:text-info-400" 
                    />
                </div>
                <div class="text-sm text-info-700 dark:text-info-300">
                    في حال فقدان جهازك، يمكنك استخدام أحد أكواد الاسترداد التي تم حفظها عند تفعيل المصادقة الثنائية.
                </div>
            </div>
        </x-filament::section>

        {{-- روابط إضافية --}}
        <div class="text-center text-sm text-gray-500 dark:text-gray-400 space-y-2">
            <p>هل تواجه مشكلة في تسجيل الدخول؟</p>
            <button 
                type="button"
                wire:click="resendCode"
                class="text-primary-600 hover:text-primary-500 dark:text-primary-400 font-medium hover:underline transition"
            >
                معلومات حول الحصول على رمز جديد
            </button>
        </div>
    </div>

    {{-- تركيز تلقائي على حقل الإدخال --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            setTimeout(() => {
                const input = document.querySelector('input[wire\\:model="code"]') 
                           || document.querySelector('input[type="text"]')
                           || document.querySelector('input[name="code"]');
                if (input) {
                    input.focus();
                }
            }, 150);
        });
    </script>
</x-filament::page>