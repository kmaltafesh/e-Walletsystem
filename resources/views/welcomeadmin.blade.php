<!-- resources/views/admin-welcome.blade.php -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>محفظتي - بوابة المسؤولينو الوكلاء</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-white">
    <!-- Navigation -->
    <nav class="fixed w-full bg-white/95 backdrop-blur-md shadow-sm z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2 text-2xl font-bold text-purple-600">
                <div class="w-8 h-8 bg-gradient-to-br from-purple-600 to-blue-600 rounded-full flex items-center justify-center text-white">
                    👨‍💼
                </div>
                محفظتي - المسؤولين و الوكلاء
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ url('admin/login') }}" class="text-gray-600 hover:text-gray-900 font-medium">
                    تسجيل الدخول
                </a>
                <a href="{{ url('/admin/register') }}"
                    class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-6 py-2 rounded-lg hover:shadow-lg transition">
                    إنشاء حساب مسؤول
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-4 bg-gradient-to-br from-purple-50 via-blue-50 to-white">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="inline-block bg-purple-100 text-purple-700 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                        🎯 لوحة التحكم الاحترافية
                    </div>
                    <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                        إدارة شاملة <span class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">لنظام المحفظة</span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-8">
                        تحكم كامل بالمستخدمين، المعاملات، والوكلاء. نظام إدارة قوي وآمن مصمم خصيصاً للمسؤولين
                    </p>
                    <div class="flex gap-4 flex-wrap">
                        <a href="{{ url('/admin/register') }}"
                            class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-8 py-4 rounded-lg hover:shadow-xl transition flex items-center gap-2 text-lg font-semibold">
                            ابدأ الإدارة الآن
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <button
                            class="border-2 border-gray-300 text-gray-900 px-8 py-4 rounded-lg hover:border-gray-400 transition font-semibold">
                            شاهد العرض التوضيحي
                        </button>
                    </div>
                    <div class="flex gap-8 mt-12 flex-wrap">
                        <div>
                            <div class="text-3xl font-bold text-purple-600">100%</div>
                            <p class="text-gray-600">تحكم كامل</p>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-purple-600">24/7</div>
                            <p class="text-gray-600">مراقبة مستمرة</p>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-purple-600">Real-time</div>
                            <p class="text-gray-600">تحديثات فورية</p>
                        </div>
                    </div>
                </div>
                <div class="hidden md:flex justify-center">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-gradient-to-r from-purple-600 to-blue-600 rounded-3xl opacity-20 blur-2xl"></div>
                        <div class="relative w-80 h-96 bg-gradient-to-br from-purple-500 to-blue-600 rounded-3xl shadow-2xl flex items-center justify-center text-white text-6xl">
                            📊
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 px-4 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">أدوات إدارية قوية</h2>
                <p class="text-xl text-gray-600">كل ما تحتاجه لإدارة نظام المحفظة بكفاءة</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="p-8 bg-gradient-to-br from-purple-50 to-white border border-purple-100 rounded-xl hover:shadow-xl transition">
                    <div class="text-4xl mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center text-white">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">إدارة المستخدمين</h3>
                    <p class="text-gray-600">تحكم كامل بحسابات المستخدمين، الصلاحيات، والمحافظ</p>
                </div>

                <!-- Feature 2 -->
                <div class="p-8 bg-gradient-to-br from-blue-50 to-white border border-blue-100 rounded-xl hover:shadow-xl transition">
                    <div class="text-4xl mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">تقارير وإحصائيات</h3>
                    <p class="text-gray-600">تحليلات متقدمة ورسوم بيانية لجميع العمليات</p>
                </div>

                <!-- Feature 3 -->
                <div class="p-8 bg-gradient-to-br from-indigo-50 to-white border border-indigo-100 rounded-xl hover:shadow-xl transition">
                    <div class="text-4xl mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center text-white">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">مراقبة المعاملات</h3>
                    <p class="text-gray-600">تتبع ومراجعة جميع التحويلات المالية بشكل فوري</p>
                </div>

                <!-- Feature 4 -->
                <div class="p-8 bg-gradient-to-br from-pink-50 to-white border border-pink-100 rounded-xl hover:shadow-xl transition">
                    <div class="text-4xl mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl flex items-center justify-center text-white">
                            <i class="fas fa-user-shield"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">أمان متقدم</h3>
                    <p class="text-gray-600">حماية قصوى مع تشفير متعدد المستويات</p>
                </div>

                <!-- Feature 5 -->
                <div class="p-8 bg-gradient-to-br from-green-50 to-white border border-green-100 rounded-xl hover:shadow-xl transition">
                    <div class="text-4xl mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center text-white">
                            <i class="fas fa-user-tie"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">إدارة الوكلاء</h3>
                    <p class="text-gray-600">تعيين وإدارة الوكلاء وصلاحياتهم بسهولة</p>
                </div>

                <!-- Feature 6 -->
                <div class="p-8 bg-gradient-to-br from-orange-50 to-white border border-orange-100 rounded-xl hover:shadow-xl transition">
                    <div class="text-4xl mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center text-white">
                            <i class="fas fa-cog"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">إعدادات النظام</h3>
                    <p class="text-gray-600">تخصيص كامل لإعدادات وسياسات المنصة</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Control Panel Preview -->
    <section class="py-20 px-4 bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">لوحة تحكم احترافية</h2>
                <p class="text-xl text-gray-600">واجهة سهلة الاستخدام وغنية بالمميزات</p>
            </div>
            <div class="bg-white rounded-2xl shadow-2xl p-8 border border-gray-200">
                <div class="grid md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-users text-3xl"></i>
                            <span class="text-sm bg-white/20 px-3 py-1 rounded-full">مباشر</span>
                        </div>
                        <p class="text-purple-100 mb-2">إجمالي المستخدمين</p>
                        <h3 class="text-4xl font-bold">2,547</h3>
                    </div>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-dollar-sign text-3xl"></i>
                            <span class="text-sm bg-white/20 px-3 py-1 rounded-full">مباشر</span>
                        </div>
                        <p class="text-blue-100 mb-2">إجمالي الأرصدة</p>
                        <h3 class="text-4xl font-bold">$1.2M</h3>
                    </div>
                    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 text-white">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-exchange-alt text-3xl"></i>
                            <span class="text-sm bg-white/20 px-3 py-1 rounded-full">اليوم</span>
                        </div>
                        <p class="text-green-100 mb-2">المعاملات</p>
                        <h3 class="text-4xl font-bold">8,432</h3>
                    </div>
                </div>
                <div class="text-center">
                    <p class="text-gray-600 mb-4">وأكثر من ذلك بكثير...</p>
                    <div class="flex gap-4 justify-center flex-wrap text-sm text-gray-600">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-500"></i>
                            تقارير مفصلة
                        </span>
                        <span class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-500"></i>
                            إشعارات فورية
                        </span>
                        <span class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-500"></i>
                            تصدير البيانات
                        </span>
                        <span class="flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-500"></i>
                            نسخ احتياطي تلقائي
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Admin Capabilities -->
    <section class="py-20 px-4 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">صلاحيات كاملة للمسؤول</h2>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-purple-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 mb-1">إنشاء وحذف الحسابات</h3>
                                <p class="text-gray-600">تحكم كامل بإدارة حسابات المستخدمين والوكلاء</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 mb-1">الموافقة على المعاملات</h3>
                                <p class="text-gray-600">مراجعة وإلغاء أي معاملة مشبوهة</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 mb-1">تعديل الأرصدة</h3>
                                <p class="text-gray-600">إضافة أو خصم الأرصدة عند الحاجة</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-orange-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 mb-1">إدارة الصلاحيات</h3>
                                <p class="text-gray-600">تحديد وتعديل صلاحيات الوكلاء والمستخدمين</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-purple-100 to-blue-100 rounded-2xl p-8 text-center">
                    <i class="fas fa-crown text-6xl text-purple-600 mb-6"></i>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">أنت المتحكم الكامل</h3>
                    <p class="text-gray-700 mb-6">تمتع بأعلى مستوى من الصلاحيات لإدارة منصتك بكفاءة</p>
                    <div class="bg-white rounded-xl p-6 shadow-lg">
                        <div class="flex items-center justify-center gap-2 text-green-600 mb-2">
                            <i class="fas fa-shield-alt text-2xl"></i>
                            <span class="font-bold text-lg">حماية فائقة</span>
                        </div>
                        <p class="text-sm text-gray-600">مع مصادقة ثنائية وسجل تدقيق كامل</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 px-4 bg-gradient-to-r from-purple-600 via-blue-600 to-indigo-600 text-white">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-4xl font-bold mb-6">ابدأ إدارة منصتك الآن</h2>
            <p class="text-xl mb-8 opacity-90">انضم إلى نظام إدارة احترافي وموثوق</p>
            <a href="{{ url('/admin/register') }}"
                class="inline-block bg-white text-purple-600 px-12 py-4 rounded-lg hover:bg-gray-100 transition font-bold text-lg shadow-xl">
                إنشاء حساب مسؤول مجاناً
            </a>
            <p class="mt-6 text-sm opacity-75">لديك حساب؟ <a href="{{ url('/admin/login') }}" class="underline font-semibold">تسجيل الدخول</a></p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h4 class="font-bold mb-4 text-lg"> محفظتي - المسؤولين</h4>
                    <p class="text-gray-400">نظام إدارة احترافي للمحافظ الإلكترونية</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">روابط سريعة</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="#" class="hover:text-white">الوثائق</a></li>
                        <li><a href="#" class="hover:text-white">الدعم الفني</a></li>
                        <li><a href="#" class="hover:text-white">API</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">القانوني</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="#" class="hover:text-white">الشروط والأحكام</a></li>
                        <li><a href="#" class="hover:text-white">سياسة الخصوصية</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">تواصل معنا</h4>
                    <p class="text-gray-400">admin@mywallet.com</p>
                    <p class="text-gray-400">+970 569 300 660</p>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2025 محفظتي. جميع الحقوق محفوظة</p>
            </div>
        </div>
    </footer>
</body>

</html>