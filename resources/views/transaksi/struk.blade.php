<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Struk</title>
    <style>
        body { font-family: monospace; width: 300px; margin: 20px auto; }
        .center { text-align: center; }
        hr { border: 0; border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; font-size: 13px; }
        td { padding: 2px 0; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="center">
        <h3 style="margin-bottom:4px;">TOKO ALAT TULIS</h3>
        <p style="font-size:12px; margin-top:0;">
            {{ $struk['tanggal'] }}<br>
            Kasir: {{ $struk['kasir'] }}<br>
            Pembeli: {{ $struk['pembeli'] }}
        </p>
    </div>
    <hr>
    <table>
        @foreach($struk['items'] as $item)
        <tr>
            <td>{{ $item['nama_barang'] }} x{{ $item['jumlah'] }}</td>
            <td style="text-align: right;">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>
    <hr>
    <table>
        <tr style="font-weight: bold;">
            <td>TOTAL</td>
            <td style="text-align: right;">Rp {{ number_format($struk['total'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>TUNAI</td>
            <td style="text-align: right;">Rp {{ number_format($struk['uang_pembeli'], 0, ',', '.') }}</td>
        </tr>
        <tr style="font-weight: bold;">
            <td>KEMBALI</td>
            <td style="text-align: right;">Rp {{ number_format($struk['kembalian'], 0, ',', '.') }}</td>
        </tr>
    </table>
    <hr>
    <div class="center" style="font-size: 12px;">Terima Kasih Telah Berbelanja!</div>
    <div class="center no-print" style="margin-top: 20px;">
        <a href="{{ route('transaksi.index') }}" style="padding: 8px 14px; border: 1px solid #333; text-decoration: none; color: #222; border-radius: 5px;">Kembali ke Transaksi</a>
    </div>
</body>
</html>