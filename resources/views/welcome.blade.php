<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FinSet</title>

    {{-- WAJIB --}}
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#ECEBFF] to-white">

    <div class="bg-white w-full max-w-md rounded-3xl shadow-xl p-10 text-center">
        <h1 class="text-4xl font-bold text-primary mb-2">FinSet</h1>
        <p class="text-gray-500 mb-8">
            Smart way to manage your finances
        </p>

        <div class="space-y-4">
            <a href="{{ route('login') }}"
               class="block w-full bg-primary text-white py-3 rounded-xl font-semibold hover:opacity-90 transition">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="block w-full border border-primary text-primary py-3 rounded-xl font-semibold hover:bg-primary hover:text-white transition">
                Register
            </a>
        </div>
    </div>

</body>
</html>
