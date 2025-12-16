<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'customer') {
            $transactions = Transaction::where('id_customer', $user->id)->with('transactionDetail.product')->get();
        } else if (in_array($user->role, ['kasir', 'admin'])) {
            $transactions = Transaction::with('transactionDetail.product')->get();
        } else {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($transactions);
    }
}
