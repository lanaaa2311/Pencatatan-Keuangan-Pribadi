<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | FinSet</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-bg to-white">

<div class="bg-white w-full max-w-md rounded-3xl shadow-soft p-10">

    {{-- LOGO --}}
    <div class="text-center mb-8">
        <div class="w-14 h-14 bg-primary rounded-2xl mx-auto mb-4"></div>
        <h1 class="text-3xl font-bold text-primary">FinSet</h1>
        <p class="text-gray-500 text-sm mt-1">
            Create your account
        </p>
    </div>

    {{-- FORM --}}
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        {{-- NAME --}}
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">
                Full Name
            </label>
            <input
                type="text"
                name="name"
                required
                autofocus
                class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm focus:ring-primary focus:border-primary"
            >
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- EMAIL --}}
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">
                Email
            </label>
            <input
                type="email"
                name="email"
                required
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

        {{-- CONFIRM PASSWORD --}}
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">
                Confirm Password
            </label>
            <input
                type="password"
                name="password_confirmation"
                required
                class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm focus:ring-primary focus:border-primary"
            >
        </div>

        {{-- BUTTON REGISTER --}}
        <button
            type="submit"
            class="w-full bg-primary text-white py-3 rounded-xl font-semibold hover:opacity-90 transition"
        >
            Register
        </button>
    </form>

    {{-- BACK TO LOGIN --}}
    <div class="text-center mt-6">
        <a href="{{ route('login') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-primary transition">
            ← Back to Login
        </a>
    </div>

</div>

</body>
</html>
