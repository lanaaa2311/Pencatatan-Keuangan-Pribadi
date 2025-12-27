<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | FinSet</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-bg to-white">

<div class="bg-white w-full max-w-md rounded-3xl shadow-soft p-10">

    {{-- LOGO --}}
    <div class="text-center mb-8">
        <div class="w-14 h-14 bg-primary rounded-2xl mx-auto mb-4"></div>
        <h1 class="text-3xl font-bold text-primary">FinSet</h1>
        <p class="text-gray-500 text-sm mt-1">
            Sign in to manage your finances
        </p>
    </div>

    {{-- FORM --}}
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- EMAIL --}}
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">
                Email
            </label>
            <input
                type="email"
                name="email"
                required
                autofocus
                class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm focus:ring-primary focus:border-primary"
            >
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- PASSWORD --}}
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">
                Password
            </label>
            <input
                type="password"
                name="password"
                required
                class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm focus:ring-primary focus:border-primary"
            >
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- REMEMBER + FORGOT --}}
        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2 text-gray-500">
                <input type="checkbox" name="remember" class="rounded">
                Remember me
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-primary hover:underline">
                    Forgot password?
                </a>
            @endif
        </div>

        {{-- BUTTON --}}
        <button
            type="submit"
            class="w-full bg-primary text-white py-3 rounded-xl font-semibold hover:opacity-90 transition"
        >
            Log in
        </button>
    </form>

    {{-- REGISTER --}}
    <p class="text-center text-sm text-gray-500 mt-6">
        Don’t have an account?
        <a href="{{ route('register') }}" class="text-primary font-semibold hover:underline">
            Register
        </a>
    </p>

</div>

</body>
</html>
