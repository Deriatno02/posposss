<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'id_kasir',
        'id_customer',
        'total',
        'diskon',
        'tunai',
        'kembalian',
        'kode',
        'status',
        'payment_method',
        'bukti_transfer',
        'nomor_meja',
        'nama_pelanggan',
        'online_payment_type',
        'payer_name',
        'payer_phone',
        'payer_address',
    ];

    // Relasi ke Model User (kasir)
    public function kasir()
    {
        return $this->belongsTo(User::class, 'id_kasir');
    }

    // Relasi ke Model User (customer)
    public function customer()
    {
        return $this->belongsTo(User::class, 'id_customer');
    }

    public function transactionDetail()
    {
        return $this->hasMany(TransactionDetail::class, 'id_transaksi');
    }
}
