    @extends('layouts.app')

    @section('content')
    <div class="flex justify-between mb-8">
    <div>
        <h2 class="text-3xl font-bold">Welcome back, Adaline!</h2>
        <p class="text-gray-500">It is the best time to manage your finances</p>
    </div>
    </div>

    <div class="grid grid-cols-4 gap-6 mb-8">
    @foreach([
    ['Total balance','$15,700','+12.1%'],
    ['Income','$8,500','+6.3%'],
    ['Expense','$6,222','-2.4%'],
    ['Total savings','$32,913','+12.1%']
    ] as [$t,$v,$p])
    <div class="bg-white rounded-2xl p-6 shadow-soft">
    <p class="text-gray-500 mb-1">{{ $t }}</p>
    <h3 class="text-3xl font-bold">{{ $v }}</h3>
    <span class="text-green-500 text-sm">{{ $p }} vs last month</span>
    </div>
    @endforeach
    </div>

    <div class="grid grid-cols-3 gap-6 mb-8">
    <div class="col-span-2 bg-white rounded-2xl p-6 shadow-soft">
    <h3 class="font-semibold mb-4">Money flow</h3>
    <canvas id="moneyChart" height="120"></canvas>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-soft text-center">
    <h3 class="font-semibold mb-4">Budget</h3>
    <canvas id="budgetChart"></canvas>
    <p class="mt-4 font-bold text-xl">$5,950</p>
    </div>
    </div>

    <div class="grid grid-cols-3 gap-6">
    <div class="col-span-2 bg-white rounded-2xl p-6 shadow-soft">
    <h3 class="font-semibold mb-4">Recent transactions</h3>
    <table class="w-full text-sm">
    <tr class="text-gray-400">
    <th>Date</th><th>Amount</th><th>Name</th><th>Method</th><th>Category</th>
    </tr>
    <tr class="border-t">
    <td>25 Jul</td><td class="text-red-500">- $10</td><td>YouTube</td><td>VISA</td><td>Subscription</td>
    </tr>
    </table>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-soft">
    <h3 class="font-semibold mb-4">Saving goals</h3>
    @foreach([['MacBook Pro',25],['New car',42],['New house',3]] as [$g,$p])
    <p class="text-sm">{{ $g }}</p>
    <div class="w-full bg-soft rounded-full h-2 mb-4">
        <div class="bg-primary h-2 rounded-full" @style(["width: {$p}%"])></div>
    </div>
    @endforeach
    </div>
    </div>
    @endsection
