<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class ReportExport implements FromCollection, WithHeadings, WithTitle
{
    protected string $type;
    protected Collection $data;
    protected array $headings;

    public function __construct(string $type, mixed $data)
    {
        $this->type = $type;
        $this->data = $data instanceof Collection ? $data : collect($data);
        $this->headings = match ($type) {
            'members' => ['No. Anggota', 'Nama', 'NIK', 'Telepon', 'Status', 'Total Simpanan', 'Pinjaman Aktif'],
            'savings' => ['Tanggal', 'Anggota', 'Jenis', 'Jumlah', 'Catatan'],
            'loans' => ['Kode', 'Anggota', 'Jumlah', 'Bunga', 'Total', 'Tenor', 'Dibayar', 'Status'],
            'transactions' => ['Tanggal', 'Jenis', 'Kategori', 'Jumlah', 'Deskripsi', 'Anggota'],
            'shu' => ['Parameter', 'Nilai'],
            default => [],
        };
    }

    public function collection(): Collection
    {
        return match ($this->type) {
            'members' => $this->data->map(fn ($m) => [
                $m->member_number,
                $m->name,
                $m->nik,
                $m->phone ?? '-',
                $m->status === 'active' ? 'Aktif' : 'Non-aktif',
                $m->savings->sum('amount'),
                $m->loans->where('status', 'approved')->count(),
            ]),
            'savings' => $this->data->map(fn ($s) => [
                $s->date->format('d/m/Y'),
                $s->member->name ?? '-',
                ucfirst($s->type),
                $s->amount,
                $s->notes ?? '-',
            ]),
            'loans' => $this->data->map(fn ($l) => [
                $l->loan_code,
                $l->member->name ?? '-',
                $l->amount,
                $l->interest_rate . '%',
                $l->total_repayment,
                $l->tenor_months . ' bln',
                $l->installments->sum('paid_amount'),
                match ($l->status) { 'pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'paid' => 'Lunas', default => $l->status },
            ]),
            'transactions' => $this->data->map(fn ($t) => [
                $t->date->format('d/m/Y'),
                $t->type === 'income' ? 'Masuk' : 'Keluar',
                $t->category,
                $t->amount,
                $t->description ?? '-',
                $t->member->name ?? '-',
            ]),
            'shu' => collect([
                ['Total Simpanan', $this->data['totalSavings']],
                ['Pinjaman Disetujui', $this->data['totalLoans']],
                ['Bunga Pinjaman', $this->data['loanInterest']],
                ['Total Pendapatan', $this->data['totalIncome']],
                ['Total Pengeluaran', $this->data['totalExpense']],
                ['Estimasi SHU', $this->data['shu']],
                ['Anggota Aktif', $this->data['memberCount']],
            ]),
            default => collect(),
        };
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function title(): string
    {
        return match ($this->type) {
            'members' => 'Anggota',
            'savings' => 'Simpanan',
            'loans' => 'Pinjaman',
            'transactions' => 'Transaksi',
            'shu' => 'SHU',
            default => 'Laporan',
        };
    }
}
