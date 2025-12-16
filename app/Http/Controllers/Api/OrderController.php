<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = Transaction::where('id_customer', $user->id)->with('transactionDetail.product')->get();
        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $total = 0;

        DB::beginTransaction();
        try {
            $transaction = Transaction::create([
                'id_customer' => $user->id,
                'total' => 0, // calculate later
                'status' => 'pending',
                'kode' => 'ORD-' . time(),
            ]);

            foreach ($request->items as $item) {
                $product = \App\Models\Product::find($item['product_id']);
                $subtotal = $product->harga * $item['quantity'];
                $total += $subtotal;

                TransactionDetail::create([
                    'id_transaksi' => $transaction->id,
                    'id_produk' => $item['product_id'],
                    'harga' => $product->harga,
                    'jumlah' => $item['quantity'],
                    'subtotal' => $subtotal,
                ]);
            }

            $transaction->update(['total' => $total]);

            DB::commit();
            return response()->json($transaction->load('transactionDetail.product'), 201);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => 'Failed to create order'], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['kasir', 'admin'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->update(['status' => $request->status]);

        return response()->json($transaction);
    }
}
