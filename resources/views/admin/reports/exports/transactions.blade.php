<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Transaksi Kas</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { margin-bottom: 5px; }
        .meta { margin-bottom: 15px; color: #666; font-size: 11px; }
        .summary { margin-bottom: 15px; }
        .summary table { width: auto; }
        .summary td { padding: 4px 12px; border: none; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background: #f5f5f5; font-weight: bold; }
        .text-right { text-align: right; }
        .footer { margin-top: 20px; font-size: 10px; color: #999; text-align: center; }
    </style>
</head>
<body>
    <h2>Rekap Transaksi Kas</h2>
    <p class="meta">Koperasi Merah Putih — Dicetak: {{ now()->format('d/m/Y H:i') }}</p>

    <div class="summary">
        <table>
            <tr><td><strong>Kas Masuk:</strong></td><td>Rp {{ number_format($summary['income'], 0, ',', '.') }}</td></tr>
            <tr><td><strong>Kas Keluar:</strong></td><td>Rp {{ number_format($summary['expense'], 0, ',', '.') }}</td></tr>
            <tr><td><strong>Saldo:</strong></td><td>Rp {{ number_format($summary['balance'], 0, ',', '.') }}</td></tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th class="text-right">Jumlah</th>
                <th>Deskripsi</th>
                <th>Anggota</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
                <tr>
                    <td>{{ $t->date->format('d/m/Y') }}</td>
                    <td>{{ $t->type === 'income' ? 'Masuk' : 'Keluar' }}</td>
                    <td>{{ $t->category }}</td>
                    <td class="text-right">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                    <td>{{ $t->description ?? '-' }}</td>
                    <td>{{ $t->member->name ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
