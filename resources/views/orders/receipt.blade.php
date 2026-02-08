<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', monospace;
            width: 80mm;
            max-width: 80mm;
            margin: 0 auto;
            padding: 10px;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .header h1 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 10px;
            color: #666;
        }
        .info {
            margin-bottom: 10px;
            font-size: 11px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        .items {
            margin-bottom: 10px;
        }
        .item {
            margin-bottom: 8px;
        }
        .item-name {
            font-weight: bold;
        }
        .item-details {
            display: flex;
            justify-content: space-between;
            color: #666;
            font-size: 11px;
        }
        .summary {
            margin-top: 10px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        .summary-row.total {
            font-weight: bold;
            font-size: 14px;
            border-top: 1px solid #000;
            padding-top: 5px;
            margin-top: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px dashed #000;
            font-size: 10px;
        }
        .footer p {
            margin-bottom: 3px;
        }
        @media print {
            body {
                width: 80mm;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>KAFE NAJWA</h1>
        <p>Jl. Contoh Alamat No. 123</p>
        <p>Telp: (021) 1234567</p>
    </div>

    <!-- Order Info -->
    <div class="info">
        <div class="info-row">
            <span>No. Order:</span>
            <span>{{ $order->order_number }}</span>
        </div>
        <div class="info-row">
            <span>Tanggal:</span>
            <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="info-row">
            <span>Meja:</span>
            <span>{{ $order->table->number ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span>Kasir:</span>
            <span>{{ $order->user->name ?? '-' }}</span>
        </div>
    </div>

    <div class="divider"></div>

    <!-- Items -->
    <div class="items">
        @foreach($order->items as $item)
        <div class="item">
            <div class="item-name">{{ $item->product->name ?? 'Item' }}</div>
            <div class="item-details">
                <span>{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
        @endforeach
    </div>

    <div class="divider"></div>

    <!-- Summary -->
    <div class="summary">
        <div class="summary-row">
            <span>Subtotal</span>
            <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span>Pajak (10%)</span>
            <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
        </div>
        @if($order->discount > 0)
        <div class="summary-row">
            <span>Diskon</span>
            <span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
        </div>
        @endif
        <div class="summary-row total">
            <span>TOTAL</span>
            <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
        </div>

        @if($order->payment)
        <div class="summary-row" style="margin-top: 10px;">
            <span>Bayar ({{ strtoupper($order->payment->method) }})</span>
            <span>Rp {{ number_format($order->payment->amount_paid, 0, ',', '.') }}</span>
        </div>
        @if($order->payment->change > 0)
        <div class="summary-row">
            <span>Kembalian</span>
            <span>Rp {{ number_format($order->payment->change, 0, ',', '.') }}</span>
        </div>
        @endif
        @endif
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>Sampai jumpa kembali</p>
        <p style="margin-top: 10px; font-size: 9px;">{{ now()->format('d/m/Y H:i:s') }}</p>
    </div>

    <!-- Print Button -->
    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #059669; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
            Cetak Struk
        </button>
    </div>
</body>
</html>
