<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FinSet</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-[#ECEBFF] min-h-screen flex p-6">

{{-- SIDEBAR --}}
<aside class="w-72 bg-white rounded-3xl shadow-soft p-6 flex flex-col justify-between">

    <div>
        <div class="flex items-center gap-3 mb-10">
            <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white font-bold">
                F
            </div>
            <h1 class="text-xl font-bold">FinSet</h1>
        </div>

        <nav class="space-y-2 text-sm">

            <a href="{{ route('dashboard') }}"
               class="flex gap-3 px-4 py-3 rounded-xl
               {{ request()->routeIs('dashboard') ? 'bg-primary text-white' : 'text-gray-500 hover:bg-soft' }}">
               🏠 Dashboard
            </a>

            <a href="{{ route('transactions.index') }}"
               class="flex gap-3 px-4 py-3 rounded-xl
               {{ request()->routeIs('transactions.*') ? 'bg-primary text-white' : 'text-gray-500 hover:bg-soft' }}">
               💳 Transactions
            </a>

            <a href="{{ route('wallet') }}" class="flex gap-3 px-4 py-3 rounded-xl text-gray-500 hover:bg-soft">
               👛 Wallet
            </a>

            <a href="{{ route('goals') }}" class="flex gap-3 px-4 py-3 rounded-xl text-gray-500 hover:bg-soft">
               🎯 Goals
            </a>

            <a href="{{ route('settings') }}" class="flex gap-3 px-4 py-3 rounded-xl text-gray-500 hover:bg-soft">
               ⚙️ Settings
            </a>
        </nav>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="text-gray-400 hover:text-primary text-sm">
            Logout
        </button>
    </form>

</aside>

<main class="flex-1 ml-6">
    @yield('content')
</main>

</body>
</html>
