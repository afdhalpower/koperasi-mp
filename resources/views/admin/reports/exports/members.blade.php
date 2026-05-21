<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Anggota</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { margin-bottom: 5px; }
        .meta { margin-bottom: 15px; color: #666; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background: #f5f5f5; font-weight: bold; }
        .text-right { text-align: right; }
        .badge { padding: 2px 6px; font-size: 10px; border-radius: 4px; }
        .footer { margin-top: 20px; font-size: 10px; color: #999; text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Anggota</h2>
    <p class="meta">Koperasi Merah Putih — Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No. Anggota</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Telepon</th>
                <th>Status</th>
                <th class="text-right">Total Simpanan</th>
                <th class="text-right">Pinjaman Aktif</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $member)
                <tr>
                    <td>{{ $member->member_number }}</td>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->nik }}</td>
                    <td>{{ $member->phone ?? '-' }}</td>
                    <td>{{ $member->status === 'active' ? 'Aktif' : 'Non-aktif' }}</td>
                    <td class="text-right">Rp {{ number_format($member->savings->sum('amount'), 0, ',', '.') }}</td>
                    <td class="text-right">{{ $member->loans->where('status', 'approved')->count() }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center">Belum ada anggota.</td></tr>
            @endforelse
        </tbody>
    </table>
    <p class="footer">Total: {{ $members->count() }} anggota</p>
</body>
</html>
