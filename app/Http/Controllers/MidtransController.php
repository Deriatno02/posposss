<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Notification;

class MidtransController extends Controller
{
    public function notification(Request $request)
    {
        try {
            $notif = new Notification();

            $transaction = $notif->transaction_status;
            $type = $notif->payment_type;
            $orderId = $notif->order_id;
            $fraud = $notif->fraud_status;

            $trx = Transaction::where('kode', $orderId)->first();

            if (!$trx) {
                Log::error('Transaction not found: ' . $orderId);
                return response()->json(['status' => 'error', 'message' => 'Transaction not found']);
            }

            // Update status berdasarkan status dari Midtrans
            switch ($transaction) {
                case 'capture':
                    if ($type == 'credit_card') {
                        if ($fraud == 'challenge') {
                            $trx->update(['status' => 'pending']);
                        } else {
                            $trx->update(['status' => 'paid']);
                        }
                    }
                    break;
                case 'settlement':
                    $trx->update(['status' => 'paid']);
                    break;
                case 'pending':
                    $trx->update(['status' => 'pending']);
                    break;
                case 'deny':
                    $trx->update(['status' => 'failed']);
                    break;
                case 'expire':
                    $trx->update(['status' => 'expired']);
                    break;
                case 'cancel':
                    $trx->update(['status' => 'cancelled']);
                    break;
                default:
                    $trx->update(['status' => 'failed']);
                    break;
            }

            Log::info('Midtrans notification processed: ' . $orderId . ' - Status: ' . $transaction);

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            Log::error('Midtrans notification error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
