<div>
    <div class="max-w-7xl mx-auto p-4 space-y-6">

        {{-- رسائل النجاح والخطأ --}}
        @if (session()->has('success'))
            <div class="p-4 bg-green-50 border border-green-200 rounded-lg flex items-start gap-3 animate-fade-in" x-data="{ show: true }" x-show="show" x-transition>
                <x-filament::icon icon="heroicon-o-check-circle" class="w-6 h-6 text-green-600 flex-shrink-0"/>
                <div class="flex-grow">
                    <p class="font-medium text-green-800">{{ session('success') }}</p>
                </div>
                <button @click="show = false" class="text-green-600 hover:text-green-800 transition">
                    <x-filament::icon icon="heroicon-o-x-mark" class="w-5 h-5"/>
                </button>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="p-4 bg-red-50 border border-red-200 rounded-lg flex items-start gap-3 animate-fade-in" x-data="{ show: true }" x-show="show" x-transition>
                <x-filament::icon icon="heroicon-o-x-circle" class="w-6 h-6 text-red-600 flex-shrink-0"/>
                <div class="flex-grow">
                    <p class="font-medium text-red-800">{{ session('error') }}</p>
                </div>
                <button @click="show = false" class="text-red-600 hover:text-red-800 transition">
                    <x-filament::icon icon="heroicon-o-x-mark" class="w-5 h-5"/>
                </button>
            </div>
        @endif

        {{-- ملخص الإحصائيات --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- المحفظة --}}
            <div class="p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-blue-600 font-medium mb-1">رصيد المحفظة</p>
                        <p id="wallet-balance" class="text-3xl font-bold text-blue-900 transition-all duration-500">
                            {{ number_format($wallet->balance ?? 0, 2) }}
                        </p>
                        <p class="text-xs text-blue-600 mt-1">شيكل</p>
                    </div>
                    <div class="p-3 bg-blue-200 rounded-lg">
                        <x-filament::icon icon="heroicon-s-wallet" class="w-8 h-8 text-blue-600"/>
                    </div>
                </div>
            </div>

            {{-- إجمالي الفواتير --}}
            <div class="p-6 bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-indigo-600 font-medium mb-1">إجمالي الفواتير</p>
                        <p class="text-3xl font-bold text-indigo-900">{{ $bills->count() }}</p>
                        <p class="text-xs text-indigo-600 mt-1">فاتورة</p>
                    </div>
                    <div class="p-3 bg-indigo-200 rounded-lg">
                        <x-filament::icon icon="heroicon-o-document-text" class="w-8 h-8 text-indigo-600"/>
                    </div>
                </div>
            </div>

            {{-- إجمالي المدفوعات --}}
            <div class="p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-green-600 font-medium mb-1">إجمالي المدفوعات</p>
                        <p class="text-3xl font-bold text-green-900">{{ number_format($payments->sum('amount'), 2) }}</p>
                        <p class="text-xs text-green-600 mt-1">شيكل</p>
                    </div>
                    <div class="p-3 bg-green-200 rounded-lg">
                        <x-filament::icon icon="heroicon-o-currency-dollar" class="w-8 h-8 text-green-600"/>
                    </div>
                </div>
            </div>

            {{-- إجمالي الشحن --}}
            <div class="p-6 bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-yellow-600 font-medium mb-1">إجمالي الشحن</p>
                        <p class="text-3xl font-bold text-yellow-900">{{ number_format($topups->sum('amount'), 2) }}</p>
                        <p class="text-xs text-yellow-600 mt-1">شيكل</p>
                    </div>
                    <div class="p-3 bg-yellow-200 rounded-lg">
                        <x-filament::icon icon="heroicon-o-credit-card" class="w-8 h-8 text-yellow-600"/>
                    </div>
                </div>
            </div>
        </div>

        {{-- قسم الذكاء الاصطناعي المالي --}}
        <div class="space-y-4">
            {{-- زر التحليل المالي --}}
            <div class="p-6 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl shadow-md border border-purple-100">
                <div class="flex flex-col lg:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="p-4 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl shadow-lg">
                            <x-filament::icon icon="heroicon-o-cpu-chip" class="w-8 h-8 text-white"/>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-1">التحليل المالي الذكي</h3>
                            <p class="text-sm text-gray-600">احصل على تحليل شامل لوضعك المالي باستخدام الذكاء الاصطناعي</p>
                        </div>
                    </div>
                    <button
                        wire:click="runFinancialAi"
                        class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-lg hover:from-purple-700 hover:to-pink-700 transition-all duration-300 shadow-md hover:shadow-xl transform hover:-translate-y-1 flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                        wire:loading.attr="disabled"
                    >
                        <span wire:loading.remove wire:target="runFinancialAi" class="flex items-center gap-2">
                            <x-filament::icon icon="heroicon-o-sparkles" class="w-5 h-5"/>
                            ابدأ التحليل الآن
                        </span>
                        <span wire:loading wire:target="runFinancialAi" class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            جاري التحليل...
                        </span>
                    </button>
                </div>
            </div>

            {{-- نتيجة التحليل --}}
            @if($aiAnalysis)
                <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden" 
                     x-data="{ show: true }" 
                     x-show="show" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 transform scale-95"
                     x-transition:enter-end="opacity-100 transform scale-100">
                    <div class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <x-filament::icon icon="heroicon-o-chart-bar" class="w-6 h-6"/>
                            <h3 class="text-lg font-bold">التحليل المالي الذكي</h3>
                        </div>
                        <button 
                            @click="show = false" 
                            class="hover:bg-white/20 rounded-lg p-1 transition"
                            aria-label="إغلاق"
                        >
                            <x-filament::icon icon="heroicon-o-x-mark" class="w-5 h-5"/>
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="prose prose-sm max-w-none">
                            {!! nl2br(e($aiAnalysis)) !!}
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-3 border-t border-gray-200">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <x-filament::icon icon="heroicon-o-information-circle" class="w-4 h-4"/>
                            <span>هذا التحليل تم إنشاؤه بواسطة الذكاء الاصطناعي</span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- المستشار المالي الذكي --}}
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-4">
                    <div class="flex items-center gap-3">
                        <x-filament::icon icon="heroicon-o-chat-bubble-left-right" class="w-6 h-6"/>
                        <h3 class="text-lg font-bold">المستشار المالي الذكي</h3>
                    </div>
                    <p class="text-indigo-100 text-sm mt-1">اسأل أي سؤال عن وضعك المالي واحصل على إجابات فورية</p>
                </div>

                <div class="p-6">
                    {{-- تاريخ المحادثة --}}
                    <div class="mb-4 space-y-4 max-h-96 overflow-y-auto px-2" style="scroll-behavior: smooth;">
                        @forelse($chatHistory as $index => $chat)
                            <div class="space-y-3" wire:key="chat-{{ $index }}">
                                {{-- رسالة المستخدم --}}
                                <div class="flex justify-end">
                                    <div class="max-w-[80%] bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-2xl rounded-tr-sm px-4 py-3 shadow-md">
                                        <div class="flex items-start gap-2">
                                            <div class="flex-grow">
                                                <p class="text-xs font-semibold mb-1 opacity-90">أنت</p>
                                                <p class="text-sm leading-relaxed">{{ $chat['user'] }}</p>
                                            </div>
                                            <x-filament::icon icon="heroicon-s-user-circle" class="w-5 h-5 flex-shrink-0"/>
                                        </div>
                                    </div>
                                </div>

                                {{-- رسالة الذكاء الاصطناعي --}}
                                <div class="flex justify-start">
                                    <div class="max-w-[80%] bg-gray-100 rounded-2xl rounded-tl-sm px-4 py-3 shadow-md">
                                        <div class="flex items-start gap-2">
                                            <x-filament::icon icon="heroicon-s-cpu-chip" class="w-5 h-5 text-purple-600 flex-shrink-0"/>
                                            <div class="flex-grow">
                                                <p class="text-xs font-semibold mb-1 text-purple-600">المستشار المالي</p>
                                                <p class="text-sm leading-relaxed text-gray-800">{{ $chat['ai'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12">
                                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-purple-100 to-pink-100 rounded-full mb-4">
                                    <x-filament::icon icon="heroicon-o-chat-bubble-bottom-center-text" class="w-10 h-10 text-purple-500"/>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-800 mb-2">ابدأ محادثة جديدة</h4>
                                <p class="text-sm text-gray-600">اسأل عن وضعك المالي، نصائح الادخار، أو أي استفسار مالي</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- نموذج إرسال الرسالة --}}
                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex gap-2">
                            <input 
                                wire:model.defer="chatMessage"
                                wire:keydown.enter="sendChat"
                                type="text"
                                class="flex-grow px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                                placeholder="اكتب سؤالك هنا..."
                                aria-label="رسالة المحادثة"
                                wire:loading.attr="disabled"
                            >
                            <button 
                                wire:click="sendChat"
                                class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-lg hover:from-purple-700 hover:to-pink-700 transition-all duration-300 shadow-md hover:shadow-lg flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                                wire:loading.attr="disabled"
                            >
                                <span wire:loading.remove wire:target="sendChat" class="flex items-center gap-2">
                                    <x-filament::icon icon="heroicon-o-paper-airplane" class="w-5 h-5"/>
                                    إرسال
                                </span>
                                <span wire:loading wire:target="sendChat">
                                    <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                            <x-filament::icon icon="heroicon-o-light-bulb" class="w-3 h-3"/>
                            اضغط Enter للإرسال السريع
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- زر التحويل السريع --}}
        <div class="p-6 bg-gradient-to-r from-cyan-50 to-blue-50 rounded-xl shadow-md border border-cyan-100 hover:shadow-lg transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="p-4 bg-gradient-to-br from-cyan-500 to-blue-500 rounded-2xl shadow-lg">
                        <x-filament::icon icon="heroicon-o-paper-airplane" class="w-8 h-8 text-white"/>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-1">تحويل مالي فوري</h3>
                        <p class="text-sm text-gray-600">أرسل الأموال بسرعة وأمان لأي شخص</p>
                    </div>
                </div>
                <a href="{{ route('customer.transfer') }}" 
                   class="px-6 py-3 bg-gradient-to-r from-cyan-600 to-blue-600 text-white font-semibold rounded-lg hover:from-cyan-700 hover:to-blue-700 transition-all duration-300 shadow-md hover:shadow-xl flex items-center gap-2 transform hover:-translate-y-1">
                    <x-filament::icon icon="heroicon-o-arrow-left" class="w-5 h-5"/>
                    ابدأ التحويل الآن
                </a>
            </div>
        </div>

        {{-- المصادقة الثنائية --}}
        <div class="p-6 bg-white rounded-xl shadow-md border border-gray-200">
            <div class="flex items-center gap-3 mb-6">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <x-filament::icon icon="heroicon-o-shield-check" class="w-6 h-6 text-purple-600"/>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-800">المصادقة الثنائية (2FA)</h2>
                    <p class="text-sm text-gray-600">حماية إضافية لحسابك</p>
                </div>
            </div>

            @if(!$is2FAEnabled)
                {{-- تفعيل المصادقة الثنائية --}}
                <div class="space-y-4">
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg flex items-start gap-3">
                        <x-filament::icon icon="heroicon-o-exclamation-triangle" class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5"/>
                        <div>
                            <p class="font-medium text-amber-900">حماية إضافية لحسابك</p>
                            <p class="text-sm text-amber-700 mt-1">قم بتفعيل المصادقة الثنائية لحماية حسابك بشكل أفضل</p>
                        </div>
                    </div>

                    @if(!$qrCodeUrl)
                        <x-filament::button 
                            color="success" 
                            wire:click="startSetup2FA" 
                            icon="heroicon-o-shield-check"
                            size="lg"
                        >
                            بدء إعداد المصادقة الثنائية
                        </x-filament::button>
                    @else
                        <div class="p-6 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="text-center space-y-4">
                                <div class="space-y-2">
                                    <p class="text-sm font-medium text-gray-700">
                                        <strong class="text-purple-600">الخطوة 1:</strong> امسح هذا الكود باستخدام تطبيق المصادقة
                                    </p>
                                    <p class="text-xs text-gray-500">(Google Authenticator أو Authy)</p>
                                </div>
                                
                                <div class="flex justify-center">
                                    <img src="{{ $qrCodeUrl }}" alt="QR Code" class="w-48 h-48 border-4 border-gray-300 rounded-xl shadow-lg">
                                </div>
                                
                                <div class="max-w-md mx-auto space-y-2">
                                    <label for="verificationCode" class="block text-sm font-medium text-gray-700">
                                        <strong class="text-purple-600">الخطوة 2:</strong> أدخل رمز التحقق المكون من 6 أرقام
                                    </label>
                                    <input 
                                        type="text" 
                                        id="verificationCode"
                                        wire:model="verificationCode"
                                        placeholder="000000"
                                        maxlength="6"
                                        class="w-full px-4 py-3 text-center text-2xl font-mono tracking-widest border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all"
                                        autofocus
                                    />
                                    @error('verificationCode')
                                        <p class="text-sm text-red-600 flex items-center justify-center gap-1">
                                            <x-filament::icon icon="heroicon-o-exclamation-circle" class="w-4 h-4"/>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="flex gap-3 justify-center">
                                    <x-filament::button 
                                        color="success" 
                                        wire:click="enable2FA" 
                                        icon="heroicon-o-check-circle"
                                        size="lg"
                                        :disabled="!$verificationCode || strlen($verificationCode) !== 6"
                                    >
                                        تأكيد وتفعيل
                                    </x-filament::button>
                                    
                                    <x-filament::button 
                                        color="gray" 
                                        wire:click="$set('qrCodeUrl', null)"
                                        icon="heroicon-o-x-mark"
                                    >
                                        إلغاء
                                    </x-filament::button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @else
                {{-- المصادقة الثنائية مفعّلة --}}
                <div class="space-y-4">
                    <div class="p-4 bg-green-50 border border-green-200 rounded-lg flex items-center gap-3">
                        <x-filament::icon icon="heroicon-o-check-circle" class="w-5 h-5 text-green-600"/>
                        <p class="text-green-800 font-medium">المصادقة الثنائية مفعّلة بنجاح ✓</p>
                    </div>

                    {{-- أكواد الاسترداد --}}
                    @if($showRecoveryCodes && count($recoveryCodes) > 0)
                        <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg">
                            <div class="flex items-start gap-2 mb-3">
                                <x-filament::icon icon="heroicon-o-key" class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5"/>
                                <div>
                                    <p class="text-sm font-semibold text-amber-900">أكواد الاسترداد</p>
                                    <p class="text-xs text-amber-700 mt-1">احفظ هذه الأكواد في مكان آمن. يمكنك استخدام كل كود مرة واحدة فقط.</p>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 mb-3">
                                @foreach($recoveryCodes as $code)
                                    <div class="group p-3 bg-white rounded-lg border border-amber-300 text-center font-mono text-sm hover:bg-amber-50 hover:border-amber-400 transition-all cursor-pointer relative" 
                                         onclick="navigator.clipboard.writeText('{{ $code }}'); this.querySelector('.copy-hint').classList.remove('hidden'); setTimeout(() => this.querySelector('.copy-hint').classList.add('hidden'), 1000)">
                                        {{ $code }}
                                        <span class="copy-hint hidden absolute inset-0 flex items-center justify-center bg-green-100 rounded-lg text-green-700 text-xs font-semibold">
                                            تم النسخ ✓
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                            
                            <div class="flex items-center gap-2 text-xs text-amber-700">
                                <x-filament::icon icon="heroicon-o-information-circle" class="w-4 h-4"/>
                                <span>انقر على أي كود لنسخه</span>
                            </div>
                        </div>
                    @endif

                    {{-- أزرار التحكم --}}
                    <div class="flex flex-wrap gap-3">
                        @if(count($recoveryCodes) > 0)
                            <x-filament::button 
                                color="gray" 
                                wire:click="toggleRecoveryCodes" 
                                icon="{{ $showRecoveryCodes ? 'heroicon-o-eye-slash' : 'heroicon-o-eye' }}"
                            >
                                {{ $showRecoveryCodes ? 'إخفاء الأكواد' : 'عرض أكواد الاسترداد' }}
                            </x-filament::button>
                        @endif
                        
                        <x-filament::button 
                            color="primary" 
                            wire:click="regenerateRecoveryCodes" 
                            icon="heroicon-o-arrow-path"
                        >
                            إنشاء أكواد جديدة
                        </x-filament::button>
                        
                        <x-filament::button 
                            color="danger" 
                            wire:click="disable2FA" 
                            icon="heroicon-o-shield-exclamation"
                            wire:confirm="هل أنت متأكد من تعطيل المصادقة الثنائية؟ سيقلل هذا من أمان حسابك."
                        >
                            تعطيل المصادقة الثنائية
                        </x-filament::button>
                    </div>
                </div>
            @endif
        </div>

      

    {{-- الفواتير --}}
    <section class="p-6 bg-white rounded-xl shadow-md border border-gray-200">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <x-filament::icon icon="heroicon-o-document-text" class="w-6 h-6 text-indigo-500"/>
            الفواتير
        </h2>

        @if($bills->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b-2 border-gray-200">
                            <th class="px-4 py-3 text-right font-semibold text-gray-700">الوصف</th>
                            <th class="px-4 py-3 text-right font-semibold text-gray-700">المبلغ</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-700">الحالة</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-700">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bills as $bill)
                        <tr class="border-b hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 font-medium">{{ $bill->name }}</td>
                            <td class="px-4 py-3 font-semibold text-gray-800">{{ number_format($bill->amount, 2) }} ش.إ</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $bill->is_paid ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    @if($bill->is_paid)
                                        <x-filament::icon icon="heroicon-o-check-circle" class="w-3 h-3 ml-1"/>
                                        مدفوعة
                                    @else
                                        <x-filament::icon icon="heroicon-o-x-circle" class="w-3 h-3 ml-1"/>
                                        غير مدفوعة
                                    @endif
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600 text-xs">{{ $bill->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12 text-gray-500">
                <x-filament::icon icon="heroicon-o-document" class="w-16 h-16 mx-auto mb-3 text-gray-300"/>
                <p class="font-medium">لا توجد فواتير حالياً</p>
            </div>
        @endif
    </section>

    {{-- المدفوعات --}}
    <section class="p-6 bg-white rounded-xl shadow-md border border-gray-200">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <x-filament::icon icon="heroicon-o-currency-dollar" class="w-6 h-6 text-green-500"/>
            المدفوعات
        </h2>

        @if($payments->count() > 0)
            <div class="space-y-3">
                @foreach($payments as $payment)
                <div class="p-4 border border-gray-200 rounded-lg hover:shadow-md transition-all">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-green-100 rounded-lg">
                                <x-filament::icon icon="heroicon-o-banknotes" class="w-5 h-5 text-green-600"/>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ number_format($payment->amount, 2) }} ش.إ</p>
                                <p class="text-sm text-gray-500">{{ $payment->type }}</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $payment->status == 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $payment->status == 'completed' ? '✓ مكتمل' : '⏳ قيد المعالجة' }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 text-gray-500">
                <x-filament::icon icon="heroicon-o-banknotes" class="w-16 h-16 mx-auto mb-3 text-gray-300"/>
                <p class="font-medium">لا توجد مدفوعات حالياً</p>
            </div>
        @endif
    </section>

    {{-- عمليات الشحن --}}
    <section class="p-6 bg-white rounded-xl shadow-md border border-gray-200">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <x-filament::icon icon="heroicon-o-credit-card" class="w-6 h-6 text-yellow-500"/>
            عمليات الشحن
        </h2>

        @if($topups->count() > 0)
            <ul class="space-y-3">
                @foreach($topups as $topup)
                <li class="p-4 border border-gray-200 rounded-lg hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-semibold text-gray-800">{{ number_format($topup->amount, 2) }} ش.إ</p>
                            <p class="text-sm text-gray-500">{{ $topup->created_at->format('Y-m-d H:i') }}</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                            {{ $topup->status == 'approved' ? 'bg-green-100 text-green-700' : 
                               ($topup->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                            {{ $topup->status == 'approved' ? '✓ موافق عليه' : 
                               ($topup->status == 'pending' ? '⏳ قيد المراجعة' : '✗ مرفوض') }}
                        </span>
                    </div>
                </li>
                @endforeach
            </ul>
        @else
            <div class="text-center py-8 text-gray-500">
                <x-filament::icon icon="heroicon-o-credit-card" class="w-16 h-16 mx-auto mb-3 text-gray-300"/>
                <p>لا توجد عمليات شحن حالياً</p>
            </div>
        @endif
    </section>
<div> {{-- العنصر الجذر الوحيد للـ Livewire Component --}}

    <div class="max-w-7xl mx-auto p-4 space-y-6">
        {{-- كل محتوى الصفحة: محفظة، فواتير، المدفوعات، 2FA ... --}}
    </div>

    {{-- زر التواصل الثابت --}}
    <div class="fixed bottom-6 right-6 z-50 flex flex-col gap-3">
        <a href="mailto:support@example.com" target="_blank" rel="noopener noreferrer" 
           class="contact-button flex items-center gap-2 bg-blue-600 text-white px-4 py-3 rounded-full shadow-lg hover:bg-blue-700 hover:shadow-2xl transition transform hover:-translate-y-1">✉️ البريد الإلكتروني</a>
        <a href="https://wa.me/972501234567" target="_blank" rel="noopener noreferrer" 
           class="contact-button flex items-center gap-2 bg-green-500 text-white px-4 py-3 rounded-full shadow-lg hover:bg-green-600 hover:shadow-2xl transition transform hover:-translate-y-1">💬 واتساب</a>
        <button onclick="document.getElementById('contactModal').classList.remove('hidden')" 
           class="contact-button flex items-center gap-2 bg-purple-600 text-white px-4 py-3 rounded-full shadow-lg hover:bg-purple-700 hover:shadow-2xl transition transform hover:-translate-y-1">📝 نموذج تواصل</button>
    </div>

    {{-- نموذج التواصل --}}
    <div id="contactModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 relative">
            <button onclick="document.getElementById('contactModal').classList.add('hidden')" 
                    class="absolute top-4 right-4 text-gray-500 hover:text-gray-900 text-xl">&times;</button>
            <h2 class="text-lg font-bold mb-4">تواصل معنا</h2>

            <form class="space-y-4">
                @csrf
                <input type="text" name="name" placeholder="الاسم" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:outline-none"/>
                <input type="email" name="email" placeholder="البريد الإلكتروني" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:outline-none"/>
                <textarea name="message" placeholder="الرسالة" rows="4" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:outline-none"></textarea>
                <button type="submit" class="w-full bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">إرسال</button>
            </form>
        </div>
    </div>

</div>

{{-- JavaScript للتأثيرات --}}
@push('scripts')

<script>
    
    // تحديث رصيد المحفظة مع تأثير بصري
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('walletUpdated', () => {
            const balanceElement = document.getElementById('wallet-balance');
            if (balanceElement) {
                balanceElement.classList.add('scale-110', 'text-green-500');
                setTimeout(() => {
                    balanceElement.classList.remove('scale-110', 'text-green-500');
                }, 600);
            }
        });
    });

    // Auto-format verification code input
    const verificationInput = document.getElementById('verificationCode');
    if (verificationInput) {
        verificationInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '').substring(0, 6);
        });
    }
</script>
@endpush
