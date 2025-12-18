<!-- resources/views/welcome.blade.php -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>محفظتي - محفظة إلكترونية آمنة</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-white">
    <!-- Navigation -->
    <nav class="fixed w-full bg-white/95 backdrop-blur-md shadow-sm z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2 text-2xl font-bold text-blue-600">
                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white">
                    💳
                </div>
                محفظتي
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 font-medium">
                    تسجيل الدخول
                </a>
                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    إنشاء حساب
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-4 bg-gradient-to-b from-blue-50 to-white">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                        محفظة إلكترونية <span class="text-blue-600">آمنة وموثوقة</span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-8">
                        أرسل واستقبل الأموال بسهولة وأمان. محفظة رقمية حديثة تجعل معاملاتك المالية أسهل من أي وقت مضى
                    </p>
                    <div class="flex gap-4 flex-wrap">
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition flex items-center gap-2 text-lg font-semibold">
                            ابدأ الآن
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <button class="border-2 border-gray-300 text-gray-900 px-8 py-3 rounded-lg hover:border-gray-400 transition font-semibold">
                            تعرف أكثر
                        </button>
                    </div>
                    <div class="flex gap-8 mt-12 flex-wrap">
                        <div>
                            <div class="text-3xl font-bold text-blue-600">50K+</div>
                            <p class="text-gray-600">مستخدم نشط</p>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-blue-600">$2M+</div>
                            <p class="text-gray-600">تحويلات شهرية</p>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-blue-600">99.9%</div>
                            <p class="text-gray-600">أمان عالي</p>
                        </div>
                    </div>
                </div>
                <div class="hidden md:flex justify-center">
                    <div class="relative w-80 h-96 bg-gradient-to-br from-blue-400 to-blue-600 rounded-3xl shadow-2xl flex items-center justify-center text-white text-6xl">
                        📱
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 px-4 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">المميزات الرئيسية</h2>
                <p class="text-xl text-gray-600">كل ما تحتاجه لإدارة أموالك في مكان واحد</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="p-8 bg-gray-50 rounded-xl hover:shadow-lg transition">
                    <div class="text-4xl mb-4 text-blue-600">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">تحويلات فورية</h3>
                    <p class="text-gray-600">حول الأموال بين الحسابات في ثوان معدودة</p>
                </div>

                <!-- Feature 2 -->
                <div class="p-8 bg-gray-50 rounded-xl hover:shadow-lg transition">
                    <div class="text-4xl mb-4 text-green-600">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">أمان عالي</h3>
                    <p class="text-gray-600">تشفير من الدرجة العسكرية لحماية بيانات عملائنا</p>
                </div>

                <!-- Feature 3 -->
                <div class="p-8 bg-gray-50 rounded-xl hover:shadow-lg transition">
                    <div class="text-4xl mb-4 text-purple-600">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">تحويلات دولية</h3>
                    <p class="text-gray-600">أرسل أموالك إلى أي مكان في العالم</p>
                </div>

                <!-- Feature 4 -->
                <div class="p-8 bg-gray-50 rounded-xl hover:shadow-lg transition">
                    <div class="text-4xl mb-4 text-orange-600">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">سهولة الاستخدام</h3>
                    <p class="text-gray-600">واجهة بسيطة وودية للجميع</p>
                </div>

                <!-- Feature 5 -->
                <div class="p-8 bg-gray-50 rounded-xl hover:shadow-lg transition">
                    <div class="text-4xl mb-4 text-red-600">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">تقارير مفصلة</h3>
                    <p class="text-gray-600">تتبع كل معاملاتك بسهولة</p>
                </div>

                <!-- Feature 6 -->
                <div class="p-8 bg-gray-50 rounded-xl hover:shadow-lg transition">
                    <div class="text-4xl mb-4 text-indigo-600">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">تطبيق محمول</h3>
                    <p class="text-gray-600">متوفر على iOS و Android</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-20 px-4 bg-blue-50">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-4xl font-bold text-gray-900 mb-16 text-center">كيف تعمل المحفظة؟</h2>
            <div class="grid md:grid-cols-4 gap-8">
                <div class="relative">
                    <div class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mb-4 mx-auto">
                        1
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 text-center mb-2">إنشاء حساب</h3>
                    <p class="text-gray-600 text-center">سجل بسهولة ببريدك الإلكتروني</p>
                </div>
                <div class="relative">
                    <div class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mb-4 mx-auto">
                        2
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 text-center mb-2">تحقق</h3>
                    <p class="text-gray-600 text-center">تحقق من هويتك بأمان</p>
                </div>
                <div class="relative">
                    <div class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mb-4 mx-auto">
                        3
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 text-center mb-2">أضف رصيد</h3>
                    <p class="text-gray-600 text-center">شحن رصيدك من بطاقتك</p>
                </div>
                <div class="relative">
                    <div class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mb-4 mx-auto">
                        4
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 text-center mb-2">ابدأ التحويل</h3>
                    <p class="text-gray-600 text-center">حول الأموال للآخرين فوراً</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-20 px-4 bg-white">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-4xl font-bold text-gray-900 mb-16 text-center">آراء المستخدمين</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gray-50 p-8 rounded-xl">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                            أ
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">أحمد علي</h4>
                            <p class="text-sm text-gray-600">رجل أعمال</p>
                        </div>
                    </div>
                    <p class="text-gray-700 mb-4">محفظة رائعة! جعلت تحويل أموالي أسهل بكثير</p>
                    <div class="flex gap-1">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                </div>

                <div class="bg-gray-50 p-8 rounded-xl">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                            ف
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">فاطمة محمد</h4>
                            <p class="text-sm text-gray-600">الطالبة</p>
                        </div>
                    </div>
                    <p class="text-gray-700 mb-4">آمنة جداً وسهلة الاستخدام. ممتازة!</p>
                    <div class="flex gap-1">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                </div>

                <div class="bg-gray-50 p-8 rounded-xl">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                            م
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">محمود إبراهيم</h4>
                            <p class="text-sm text-gray-600">موظف</p>
                        </div>
                    </div>
                    <p class="text-gray-700 mb-4">أفضل محفظة جربتها. موصى بها بشدة</p>
                    <div class="flex gap-1">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 px-4 bg-gradient-to-r from-blue-600 to-blue-800 text-white">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-4xl font-bold mb-6">جاهز لبدء رحلتك المالية؟</h2>
            <p class="text-xl mb-8 opacity-90">انضم إلى آلاف المستخدمين الذين يثقون بمحفظتنا</p>
            <a href="{{ route('register') }}" class="inline-block bg-white text-blue-600 px-12 py-4 rounded-lg hover:bg-gray-100 transition font-bold text-lg">
                إنشاء حساب مجاني الآن
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h4 class="font-bold mb-4 text-lg">محفظتي</h4>
                    <p class="text-gray-400">محفظة إلكترونية آمنة وموثوقة</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">الروابط</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="#" class="hover:text-white">حول</a></li>
                        <li><a href="#" class="hover:text-white">الميزات</a></li>
                        <li><a href="#" class="hover:text-white">الأسعار</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">القانوني</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="#" class="hover:text-white">الشروط</a></li>
                        <li><a href="#" class="hover:text-white">الخصوصية</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">تواصل معنا</h4>
                    <p class="text-gray-400">support@mywallet.com</p>
                    <p class="text-gray-400">+970 969 300 660</p>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2025 محفظتي. جميع الحقوق محفوظة</p>
            </div>
        </div>
    </footer>
</body>
</html>