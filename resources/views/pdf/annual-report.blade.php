<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">    
    <title>Laporan Tahunan {{ $year }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header h2 { margin: 5px 0; font-size: 18px; }
        .summary { margin-bottom: 20px; border: 1px solid #ddd; padding: 15px; }
        .summary h3 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { text-align: center; margin-top: 40px; font-size: 10px; color: #888; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Donasi Tahunan</h1>
        <h2>{{ config('app.name') }} - Tahun {{ $year }}</h2>
    </div>

    <div class="summary">
        <h3>Ringkasan Laporan</h3>
        <p><strong>Total Donasi Terkumpul:</strong> Rp {{ number_format($totalDonation) }}</p>
        <p><strong>Jumlah Transaksi:</strong> {{ $totalTransactions }}</p>
        <p><strong>Jumlah Donatur Unik:</strong> {{ $totalDonors }}</p>
    </div>

    <h3>Rekapitulasi per Program</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Program</th>
                <th>Total Terkumpul</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($recapPerProgram as $recap)
            <tr>
                <td>{{ $recap->title }}</td>
                <td>Rp {{ number_format($recap->total_amount) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh sistem pada tanggal {{ now()->format('d F Y') }}.</p>
    </div>
</body>
</html>