<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Simpanan</title>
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
    <h2>Rekap Simpanan</h2>
    <p class="meta">Koperasi Merah Putih — Dicetak: {{ now()->format('d/m/Y H:i') }}</p>

    <div class="summary">
        <table>
            <tr><td><strong>Pokok:</strong></td><td>Rp {{ number_format($summary['pokok'], 0, ',', '.') }}</td></tr>
            <tr><td><strong>Wajib:</strong></td><td>Rp {{ number_format($summary['wajib'], 0, ',', '.') }}</td></tr>
            <tr><td><strong>Sukarela:</strong></td><td>Rp {{ number_format($summary['sukarela'], 0, ',', '.') }}</td></tr>
            <tr><td><strong>Total:</strong></td><td>Rp {{ number_format($summary['total'], 0, ',', '.') }}</td></tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Anggota</th>
                <th>Jenis</th>
                <th class="text-right">Jumlah</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($savings as $saving)
                <tr>
                    <td>{{ $saving->date->format('d/m/Y') }}</td>
                    <td>{{ $saving->member->name ?? '-' }}</td>
                    <td>{{ ucfirst($saving->type) }}</td>
                    <td class="text-right">Rp {{ number_format($saving->amount, 0, ',', '.') }}</td>
                    <td>{{ $saving->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center">Belum ada data simpanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
