<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.2;
            margin: 0;
            padding: 10px;
            max-width: 300px;
            margin: 0 auto;
        }

        .receipt-header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .receipt-header h1 {
            font-size: 16px;
            margin: 0;
            font-weight: bold;
        }

        .receipt-header p {
            margin: 2px 0;
            font-size: 10px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }

        .info-label {
            font-weight: bold;
        }

        .transaction-details {
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .customer-info {
            background: #f8f9fa;
            padding: 5px;
            margin: 5px 0;
            border-radius: 3px;
        }

        .items-header {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
            margin-bottom: 5px;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }

        .item-name {
            flex: 2;
        }

        .item-qty {
            flex: 1;
            text-align: center;
        }

        .item-price {
            flex: 1;
            text-align: right;
        }

        .total-section {
            border-top: 1px solid #000;
            padding-top: 5px;
            margin-top: 10px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            margin: 3px 0;
        }

        .grand-total {
            font-size: 14px;
            border-top: 1px dashed #000;
            padding-top: 5px;
            margin-top: 5px;
        }

        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 10px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }

        .dashed-line {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="receipt-header">
        <h1>RESTO KASIR POS</h1>
        <p>Jl. Contoh No. 123</p>
        <p>Telp: (021) 12345678</p>
        <p>STRUK TRANSAKSI</p>
    </div>

    <!-- Transaction Info -->
    <div class="transaction-details">
        <div class="info-row">
            <span class="info-label">No. Transaksi:</span>
            <span>{{ $transaction->kode }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal:</span>
            <span>{{ $tanggal }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Kasir:</span>
            <span>{{ $kasir ? $kasir->name : 'System' }}</span>
        </div>

        <!-- Customer Info for TRX transactions -->
        @if(str_starts_with($transaction->kode, 'TRX-'))
        <div class="customer-info">
            <div class="info-row">
                <span class="info-label">Nama Pelanggan:</span>
                <span>{{ $nama_pelanggan ?: '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Nomor Meja:</span>
                <span>{{ $nomor_meja ?: '-' }}</span>
            </div>
        </div>
        @endif
    </div>

    <!-- Items Header -->
    <div class="items-header">
        <span class="item-name">Item</span>
        <span class="item-qty">Qty</span>
        <span class="item-price">Total</span>
    </div>

    <!-- Items List -->
    @foreach($details as $detail)
    <div class="item-row">
        <span class="item-name">{{ $detail->nama_produk ?: $detail->produk->nama }}</span>
        <span class="item-qty">{{ $detail->qty }}</span>
        <span class="item-price">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
    </div>
    @endforeach

    <!-- Total Section -->
    <div class="total-section">
        <div class="total-row">
            <span>Subtotal:</span>
            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>

        @if($diskon > 0)
        <div class="total-row">
            <span>Diskon:</span>
            <span>-Rp {{ number_format($diskon, 0, ',', '.') }}</span>
        </div>
        @endif

        <div class="grand-total total-row">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($total - $diskon, 0, ',', '.') }}</span>
        </div>

        @if($tunai > 0)
        <div class="total-row">
            <span>Tunai:</span>
            <span>Rp {{ number_format($tunai, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Kembalian:</span>
            <span>Rp {{ number_format($kembalian, 0, ',', '.') }}</span>
        </div>
        @endif

        <div class="total-row">
            <span>Metode:</span>
            <span>{{ $payment_method }}</span>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Terima Kasih Atas Kunjungan Anda</p>
        <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
        <div class="dashed-line"></div>
        <p>=== Sistem Kasir POS ===</p>
    </div>
</body>
</html>
