@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-6">Edit Transaction</h2>

<form method="POST" action="{{ route('transactions.update',$transaction) }}"
class="bg-white p-6 rounded-xl shadow w-1/2">
@csrf @method('PUT')

<input name="name" value="{{ $transaction->name }}" class="input mb-3">
<input name="amount" value="{{ $transaction->amount }}" class="input mb-3">
<input name="category" value="{{ $transaction->category }}" class="input mb-3">
<input name="method" value="{{ $transaction->method }}" class="input mb-3">

<button class="bg-primary text-white px-4 py-2 rounded-xl">Update</button>
<a href="{{ route('transactions.index') }}" class="ml-3">Back</a>
</form>
@endsection
