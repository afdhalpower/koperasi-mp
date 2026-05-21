<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Estimasi SHU</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { margin-bottom: 5px; }
        .meta { margin-bottom: 15px; color: #666; font-size: 11px; }
        .summary table { width: auto; border-collapse: collapse; margin-bottom: 15px; }
        .summary td { padding: 4px 12px; border: 1px solid #ddd; }
        .summary td:first-child { font-weight: bold; background: #f5f5f5; }
        .total { font-size: 16px; font-weight: bold; }
        .formula { margin-top: 20px; padding: 12px; background: #f9f9f9; border: 1px solid #ddd; }
        .footer { margin-top: 20px; font-size: 10px; color: #999; text-align: center; }
    </style>
</head>
<body>
    <h2>Estimasi Sisa Hasil Usaha (SHU)</h2>
    <p class="meta">Koperasi Merah Putih — Dicetak: {{ now()->format('d/m/Y H:i') }}</p>

    <div class="summary">
        <table>
            <tr><td>Total Simpanan</td><td>Rp {{ number_format($totalSavings, 0, ',', '.') }}</td></tr>
            <tr><td>Pinjaman Disetujui</td><td>Rp {{ number_format($totalLoans, 0, ',', '.') }}</td></tr>
            <tr><td>Bunga Pinjaman</td><td>Rp {{ number_format($loanInterest, 0, ',', '.') }}</td></tr>
            <tr><td>Total Pendapatan</td><td>Rp {{ number_format($totalIncome, 0, ',', '.') }}</td></tr>
            <tr><td>Total Pengeluaran</td><td>Rp {{ number_format($totalExpense, 0, ',', '.') }}</td></tr>
            <tr><td class="total">Estimasi SHU</td><td class="total">Rp {{ number_format($shu, 0, ',', '.') }}</td></tr>
        </table>
    </div>

    <div class="formula">
        <p><strong>Perhitungan:</strong></p>
        <p>SHU = Total Pendapatan + Bunga Pinjaman - Total Pengeluaran</p>
        <p>SHU = Rp {{ number_format($totalIncome, 0, ',', '.') }} + Rp {{ number_format($loanInterest, 0, ',', '.') }} - Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
        <p class="total">SHU = Rp {{ number_format($shu, 0, ',', '.') }}</p>
        @if($memberCount > 0)
            <p><strong>Estimasi SHU per Anggota:</strong> Rp {{ number_format($shu / $memberCount, 0, ',', '.') }}</p>
        @endif
        <p><strong>Anggota Aktif:</strong> {{ $memberCount }}</p>
    </div>
</body>
</html>
