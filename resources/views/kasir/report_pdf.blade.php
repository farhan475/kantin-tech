<!DOCTYPE html>
<html>
<head>
    <title>Laporan Harian - Zesty Mayo</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { color: #E67E22; margin: 0; }
        .header p { margin: 5px 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #5D8233; color: white; }
        .total { text-align: right; font-size: 14px; font-weight: bold; margin-top: 15px; }
        .status-paid { color: green; font-weight: bold; }
        .status-unpaid { color: orange; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h1>ZESTY MAYO</h1>
        <p>Laporan Transaksi Harian</p>
        <p>Tanggal: {{ $date }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pelanggan</th>
                <th>Waktu</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->created_at->format('H:i:s') }}</td>
                <td>
                    @if($order->status == 'paid')
                        <span class="status-paid">LUNAS</span>
                        @php $grandTotal += $order->total_price; @endphp
                    @else
                        <span class="status-unpaid">{{ strtoupper($order->status) }}</span>
                    @endif
                </td>
                <td>Rp {{ number_format($order->total_price) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total Pendapatan (Lunas): Rp {{ number_format($grandTotal) }}
    </div>

    <div style="margin-top: 30px; text-align: right;">
        <p>Dicetak oleh: {{ auth()->user()->name }}</p>
    </div>

</body>
</html>