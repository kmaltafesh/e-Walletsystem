{{-- resources/views/livewire/customer/partials/two-factor-authentication.blade.php --}}

<div class="p-6 bg-white rounded-xl shadow-md border border-gray-200">
    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
        <x-filament::icon icon="heroicon-o-shield-check" class="w-6 h-6 text-purple-500"/>
        المصادقة الثنائية (2FA)
    </h2>

    @if(!$is2FAEnabled)
        {{-- تفعيل المصادقة الثنائية --}}
        <div class="space-y-4">
            <x-filament::alert type="warning" icon="heroicon-o-exclamation-triangle">
                قم بتفعيل المصادقة الثنائية لحماية حسابك بشكل أفضل
            </x-filament::alert>

            @if(!$qrCodeUrl)
                {{-- زر بدء الإعداد --}}
                <x-filament::button 
                    color="success" 
                    wire:click="startSetup2FA" 
                    icon="heroicon-o-shield-check"
                    size="lg">
                    بدء إعداد المصادقة الثنائية
                </x-filament::button>
            @else
                {{-- خطوات الإعداد --}}
                <div class="p-6 bg-gray-50 rounded-lg border border-gray-200">
                    <div class="text-center space-y-4">
                        {{-- الخطوة 1: مسح QR Code --}}
                        <div>
                            <p class="text-sm font-medium text-gray-700 mb-2">
                                <strong>الخطوة 1:</strong> امسح هذا الكود باستخدام تطبيق المصادقة
                            </p>
                            <p class="text-xs text-gray-500 mb-4">
                                (Google Authenticator أو Authy)
                            </p>
                            <div class="flex justify-center">
                                <img src="{{ $qrCodeUrl }}" 
                                     alt="QR Code" 
                                     class="w-48 h-48 border-2 border-gray-300 rounded-lg">
                            </div>
                        </div>
                        
                        {{-- الخطوة 2: إدخال رمز التحقق --}}
                        <div class="max-w-md mx-auto">
                            <label for="verificationCode" class="block text-sm font-medium text-gray-700 mb-2">
                                <strong>الخطوة 2:</strong> أدخل رمز التحقق المكون من 6 أرقام
                            </label>
                            <input 
                                type="text" 
                                id="verificationCode"
                                wire:model="verificationCode"
                                placeholder="000000"
                                maxlength="6"
                                class="w-full px-4 py-3 text-center text-2xl font-mono border-2 border-gray-300 rounded-lg 
                                       focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all"
                                autofocus
                            />
                            @error('verificationCode')
                                <p class="mt-2 text-sm text-red-600 flex items-center justify-center gap-1">
                                    <x-filament::icon icon="heroicon-o-exclamation-circle" class="w-4 h-4"/>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- أزرار التحكم --}}
                        <div class="flex gap-3 justify-center">
                            <x-filament::button 
                                color="success" 
                                wire:click="enable2FA" 
                                icon="heroicon-o-check-circle"
                                size="lg"
                                :disabled="!$verificationCode || strlen($verificationCode) !== 6">
                                تأكيد وتفعيل
                            </x-filament::button>
                            
                            <x-filament::button 
                                color="gray" 
                                wire:click="$set('qrCodeUrl', null)"
                                icon="heroicon-o-x-mark">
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
            <x-filament::alert type="success" icon="heroicon-o-check-circle">
                المصادقة الثنائية مفعّلة ✓
            </x-filament::alert>

            {{-- أكواد الاسترداد --}}
            @if($showRecoveryCodes && count($recoveryCodes) > 0)
                <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg">
                    <div class="flex items-start gap-2 mb-3">
                        <x-filament::icon icon="heroicon-o-key" class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5"/>
                        <div>
                            <p class="text-sm font-semibold text-amber-900">أكواد الاسترداد</p>
                            <p class="text-xs text-amber-700 mt-1">
                                احفظ هذه الأكواد في مكان آمن. يمكنك استخدام كل كود مرة واحدة فقط 
                                لتسجيل الدخول إذا فقدت الوصول إلى تطبيق المصادقة.
                            </p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2 mb-3">
                        @foreach($recoveryCodes as $code)
                            <div class="p-3 bg-white rounded-lg border border-amber-300 text-center 
                                        font-mono text-sm hover:bg-amber-50 transition-colors cursor-pointer" 
                                 onclick="navigator.clipboard.writeText('{{ $code }}'); 
                                          this.classList.add('bg-green-100'); 
                                          setTimeout(() => this.classList.remove('bg-green-100'), 500)">
                                {{ $code }}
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
                        :icon="$showRecoveryCodes ? 'heroicon-o-eye-slash' : 'heroicon-o-eye'">
                        {{ $showRecoveryCodes ? 'إخفاء الأكواد' : 'عرض أكواد الاسترداد' }}
                    </x-filament::button>
                @endif
                
                <x-filament::button 
                    color="primary" 
                    wire:click="regenerateRecoveryCodes" 
                    icon="heroicon-o-arrow-path">
                    إنشاء أكواد جديدة
                </x-filament::button>
                
                <x-filament::button 
                    color="danger" 
                    wire:click="disable2FA" 
                    icon="heroicon-o-shield-exclamation"
                    wire:confirm="هل أنت متأكد من تعطيل المصادقة الثنائية؟ سيقلل هذا من أمان حسابك.">
                    تعطيل المصادقة الثنائية
                </x-filament::button>
            </div>
        </div>
    @endif
</div>