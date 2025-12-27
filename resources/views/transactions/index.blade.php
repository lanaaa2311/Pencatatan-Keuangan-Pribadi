@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Transactions</h1>

<div class="bg-white rounded-2xl p-6 mb-8 shadow">
    <form action="{{ route('transactions.store') }}" method="POST"
          class="grid grid-cols-7 gap-4 items-end">
        @csrf

        <input type="text" name="name" placeholder="Name"
               class="border rounded-lg px-3 py-2" required>

        <input type="text" name="amount" placeholder="Amount"
               class="border rounded-lg px-3 py-2"
               oninput="formatCurrency(this)" required>

        <input type="text" name="category" placeholder="Category"
               class="border rounded-lg px-3 py-2" required>

        <input type="text" name="method" placeholder="Method"
               class="border rounded-lg px-3 py-2" required>

        <select name="type" class="border rounded-lg px-3 py-2" required>
            <option value="">Type</option>
            <option value="income">Income</option>
            <option value="expense">Expense</option>
        </select>

        <input type="date" name="date"
               class="border rounded-lg px-3 py-2" required>

        <button class="bg-primary text-white px-4 py-2 rounded-lg">
            Add
        </button>
    </form>
</div>

{{-- TABLE --}}
<div class="bg-white rounded-2xl p-6 shadow">
<table class="w-full text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th>Name</th>
            <th>Amount</th>
            <th>Category</th>
            <th>Method</th>
            <th>Type</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @foreach($transactions as $t)
        <tr class="border-t">
            <td>{{ $t->name }}</td>
            <td>Rp {{ number_format($t->amount,0,',','.') }}</td>
            <td>{{ $t->category }}</td>
            <td>{{ $t->method }}</td>
            <td>{{ ucfirst($t->type) }}</td>
            <td>{{ $t->date }}</td>
            <td class="flex gap-2">
                <a href="{{ route('transactions.edit',$t) }}" class="text-blue-500">Edit</a>
                <form method="POST" action="{{ route('transactions.destroy',$t) }}">
                    @csrf @method('DELETE')
                    <button class="text-red-500">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
