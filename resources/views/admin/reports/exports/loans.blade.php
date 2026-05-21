<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Pinjaman</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { margin-bottom: 5px; }
        .meta { margin-bottom: 15px; color: #666; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background: #f5f5f5; font-weight: bold; }
        .text-right { text-align: right; }
        .footer { margin-top: 20px; font-size: 10px; color: #999; text-align: center; }
    </style>
</head>
<body>
    <h2>Rekap Pinjaman</h2>
    <p class="meta">Koperasi Merah Putih — Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Anggota</th>
                <th class="text-right">Jumlah</th>
                <th class="text-right">Bunga</th>
                <th class="text-right">Total</th>
                <th class="text-right">Tenor</th>
                <th class="text-right">Dibayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loans as $loan)
                @php $labels = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'paid' => 'Lunas']; @endphp
                <tr>
                    <td>{{ $loan->loan_code }}</td>
                    <td>{{ $loan->member->name ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($loan->amount, 0, ',', '.') }}</td>
                    <td class="text-right">{{ $loan->interest_rate }}%</td>
                    <td class="text-right">Rp {{ number_format($loan->total_repayment, 0, ',', '.') }}</td>
                    <td class="text-right">{{ $loan->tenor_months }} bln</td>
                    <td class="text-right">Rp {{ number_format($loan->installments->sum('paid_amount'), 0, ',', '.') }}</td>
                    <td>{{ $labels[$loan->status] ?? $loan->status }}</td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center">Belum ada data pinjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
