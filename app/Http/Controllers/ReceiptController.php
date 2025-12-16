<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ReceiptController extends Controller
{
    // ---------------------------------------------
    // Fungsi untuk MENGUNDUH (download) struk dalam bentuk PDF
    // ---------------------------------------------
    public function generatePDF($transactionId)
    {
        // Ambil transaksi lengkap dengan detail produk dan kasir
        $transaction = Transaction::with(['transactionDetail.produk', 'kasir'])
            ->findOrFail($transactionId);

        // ---------------------------------------------
        // CEK HAK AKSES (Authorization)
        // ---------------------------------------------

        // Jika user adalah customer, dia hanya boleh melihat struk miliknya sendiri
        if (Auth::user()->role === 'customer' && $transaction->id_customer !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Jika user adalah kasir
        if (Auth::user()->role === 'kasir' && $transaction->id_customer && $transaction->id_customer !== Auth::id()) {
            // Kasir hanya boleh melihat struk transaksi yang dia proses sendiri
            if ($transaction->id_kasir !== Auth::id()) {
                abort(403, 'Unauthorized');
            }
        }

        // ---------------------------------------------
        // DATA YANG AKAN DIKIRIM KE VIEW PDF
        // ---------------------------------------------
        $data = [
            'transaction'     => $transaction,
            'kasir'           => $transaction->kasir,
            'details'         => $transaction->transactionDetail,
            'total'           => $transaction->total,
            'diskon'          => $transaction->diskon,
            'tunai'           => $transaction->tunai,
            'kembalian'       => $transaction->kembalian,
            'payment_method'  => 'Langsung', // Metode pembayaran (offline)
            'tanggal'         => $transaction->created_at->format('d/m/Y H:i:s'),
            'nama_pelanggan'  => $transaction->nama_pelanggan,
            'nomor_meja'      => $transaction->nomor_meja,
        ];

        // Load view struk ke PDF
        $pdf = Pdf::loadView('receipts.transaction', $data);
        $pdf->setPaper('a4', 'portrait');

        // Download PDF dengan nama file unik berdasarkan kode transaksi
        return $pdf->download('struk-' . $transaction->kode . '.pdf');
    }

    // ---------------------------------------------
    // Fungsi untuk MENAMPILKAN struk di halaman (PREVIEW)
    // ---------------------------------------------
    public function preview($transactionId)
    {
        // Ambil transaksi lengkap
        $transaction = Transaction::with(['transactionDetail.produk', 'kasir'])
            ->findOrFail($transactionId);

        // ---------------------------------------------
        // CEK HAK AKSES
        // ---------------------------------------------
        if (Auth::user()->role === 'customer' && $transaction->id_customer !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if (Auth::user()->role === 'kasir' && $transaction->id_customer && $transaction->id_customer !== Auth::id()) {
            if ($transaction->id_kasir !== Auth::id()) {
                abort(403, 'Unauthorized');
            }
        }

        // ---------------------------------------------
        // DATA UNTUK VIEW
        // ---------------------------------------------
        $data = [
            'transaction'     => $transaction,
            'kasir'           => $transaction->kasir,
            'details'         => $transaction->transactionDetail,
            'total'           => $transaction->total,
            'diskon'          => $transaction->diskon,
            'tunai'           => $transaction->tunai,
            'kembalian'       => $transaction->kembalian,
            'payment_method'  => 'Langsung',
            'tanggal'         => $transaction->created_at->format('d/m/Y H:i:s'),
            'nama_pelanggan'  => $transaction->nama_pelanggan,
            'nomor_meja'      => $transaction->nomor_meja,
        ];

        // Tampilkan halaman struk (HTML view bukan PDF)
        return view('receipts.transaction', $data);
    }
}
