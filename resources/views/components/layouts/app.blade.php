<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'لوحة تحكم المستخدم' }} - تطبيق المحفظة</title>
    
    <!-- تحميل Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- خط Inter وخصائص التصميم الأساسية -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f9fc;
        }
        .wallet-card {
            background: linear-gradient(135deg, #1e3a8a 0%, #172554 100%);
            box-shadow: 0 10px 30px rgba(30, 58, 138, 0.4);
        }
    </style>
    @livewireStyles
</head>
<body class="antialiased">

    <!-- شريط التنقل العلوي -->
  <nav class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- الشعار على اليسار -->
            <div class="w-1/3 flex items-center">
                <span class="text-2xl font-bold text-gray-800">محفظتي</span>
            </div>

            <!-- زر الصفحة الرئيسية في المنتصف -->
            <div class="w-1/3 flex justify-center">
                <a href="{{ route('customer.panel') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xl font-semibold text-gray-800 hover:text-white hover:bg-indigo-600 transition duration-200">
                    <span class="text-2xl">🏠</span>
                    <span>الصفحة الرئيسية</span>
                </a>
            </div>

            <!-- معلومات المستخدم / تسجيل الدخول / الخروج على اليمين -->
            <div class="w-1/3 flex items-center justify-end space-x-4 space-x-reverse">
                @auth
                    <div class="text-gray-600 hover:text-gray-900 transition duration-150">
                        مرحباً، {{ Auth::user()->name }}
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-white hover:bg-red-600 transition p-2 rounded-lg bg-red-50">
                            تسجيل الخروج
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 transition px-3 py-1 rounded-lg">
                        تسجيل الدخول
                    </a>
                    <a href="{{ route('register') }}" class="text-white bg-indigo-600 px-3 py-1.5 rounded-lg text-sm hover:bg-indigo-700 transition">
                        إنشاء حساب
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- القائمة المتجاوبة للهواتف -->
    <div class="sm:hidden mt-2 px-4">
        <div class="flex flex-col space-y-2">

            <!-- زر الصفحة الرئيسية -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-lg font-semibold text-gray-800 hover:text-white hover:bg-indigo-600 transition duration-200">
                <span class="text-xl">🏠</span>
                <span>الصفحة الرئيسية</span>
            </a>

            @auth
                <div class="text-gray-600 hover:text-gray-900 transition duration-150">
                    مرحباً، {{ Auth::user()->name }}
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-white hover:bg-red-600 transition p-2 rounded-lg w-full text-start">
                        تسجيل الخروج
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 transition px-3 py-2 rounded-lg">
                    تسجيل الدخول
                </a>
                <a href="{{ route('register') }}" class="text-white bg-indigo-600 px-3 py-1.5 rounded-lg text-sm hover:bg-indigo-700 transition w-full text-center">
                    إنشاء حساب
                </a>
            @endauth
        </div>
    </div>
</nav>


    <!-- المحتوى الرئيسي -->
    <main class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{ $slot }}
        </div>
    </main>

    <!-- تذييل الصفحة -->
    <footer class="bg-gray-100 border-t border-gray-200 mt-10">
        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-500">
            &copy; 2024 تطبيق المحفظة. جميع الحقوق محفوظة.
        </div>
    </footer>

    @livewireScripts
    @stack('scripts')  <!-- أضف هذا السطر هنا -->
</body>
</html>