<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $income = Transaction::where('user_id', $userId)
            ->where('amount', '>', 0)
            ->sum('amount');

        $expense = Transaction::where('user_id', $userId)
            ->where('amount', '<', 0)
            ->sum('amount');

        return view('dashboard', [
            'income' => abs($income),
            'expense' => abs($expense),
            'balance' => $income + $expense,
            'totalTransactions' => Transaction::where('user_id',$userId)->count()
        ]);
    }
}
