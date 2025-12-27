<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'amount' => 'required',
            'category' => 'required',
        'method' => 'required',
        'type' => 'required|in:income,expense',
        'date' => 'required|date',
        ]);

        Transaction::create([
            'user_id'  => Auth::id(),
            'name' => $request->name,
            'amount' => str_replace('.', '', $request->amount),
            'category' => $request->category,
            'method' => $request->method,
            'type' => $request->type,
            'date' => $request->date,
        ]);

        return redirect()->back();
    }

    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $transaction->update($request->all());
        return redirect()->route('transactions.index');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->back();
    }
}
