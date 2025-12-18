<div class="min-h-screen flex justify-center items-center bg-gray-100">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md text-center">

        <h1 class="text-2xl font-bold mb-4">Verify Your Email</h1>

        <p class="text-gray-600 mb-6">
            Before accessing your account, please verify your email address.  
            A verification link has been sent to your email.
        </p>

        @if (session('message'))
            <p class="text-green-600 font-medium mb-4">{{ session('message') }}</p>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button 
                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button class="text-red-600 hover:underline">
                Logout
            </button>
        </form>

    </div>
</div>
