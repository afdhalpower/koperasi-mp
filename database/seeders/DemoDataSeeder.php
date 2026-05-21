<?php

namespace Database\Seeders;

use App\Models\Loan;
use App\Models\Member;
use App\Models\Meeting;
use App\Models\MeetingDecision;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Saving;
use App\Models\Transaction;
use Database\Factories\LoanFactory;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $members = Member::factory(20)->create();

        // Simpanan: setiap anggota punya pokok + beberapa wajib/sukarela
        foreach ($members as $member) {
            Saving::factory()->create([
                'member_id' => $member->id,
                'type' => 'pokok',
                'amount' => 50000,
                'date' => $member->join_date,
            ]);

            Saving::factory(random_int(3, 12))->create([
                'member_id' => $member->id,
                'type' => 'wajib',
                'amount' => 25000,
            ]);

            Saving::factory(random_int(0, 5))->create([
                'member_id' => $member->id,
                'type' => 'sukarela',
            ]);
        }

        // Pinjaman: ~10 anggota punya 1-2 pinjaman
        $approvedMembers = $members->random(12);
        foreach ($approvedMembers as $member) {
            $loan = Loan::factory()
                ->approved()
                ->create(['member_id' => $member->id]);

            // Generate angsuran sesuai tenor
            for ($i = 1; $i <= $loan->tenor_months; $i++) {
                $dueDate = (new \DateTime($loan->created_at->format('Y-m-d')))->modify("+{$i} months");

                $installment = $loan->installments()->create([
                    'installment_number' => $i,
                    'due_date' => $dueDate->format('Y-m-d'),
                    'amount' => $loan->installment_amount,
                    'paid_amount' => 0,
                    'paid_at' => null,
                    'status' => 'pending',
                ]);

                // Bayar angsuran yang sudah lewat (6 bulan pertama)
                if ($i <= min(6, $loan->tenor_months)) {
                    $installment->update([
                        'paid_amount' => $loan->installment_amount,
                        'paid_at' => $dueDate->modify('+1 day')->format('Y-m-d H:i:s'),
                        'status' => 'paid',
                    ]);

                    Transaction::create([
                        'type' => 'income',
                        'category' => 'Angsuran Pinjaman',
                        'amount' => $loan->installment_amount,
                        'date' => $dueDate->format('Y-m-d'),
                        'description' => "Angsuran ke-{$i} - {$loan->loan_code}",
                        'member_id' => $member->id,
                        'reference_type' => Loan::class,
                        'reference_id' => $loan->id,
                    ]);
                }
            }

            // Kalau lunas, update status
            if ($loan->installments()->where('status', 'paid')->count() === $loan->tenor_months) {
                $loan->update(['status' => 'paid']);
            }

            Transaction::create([
                'type' => 'income',
                'category' => 'Bunga Pinjaman',
                'amount' => $loan->total_repayment - $loan->amount,
                'date' => $loan->approved_at ?? now(),
                'description' => "Bunga - {$loan->loan_code}",
                'member_id' => $member->id,
                'reference_type' => Loan::class,
                'reference_id' => $loan->id,
            ]);
        }

        // Kategori produk + produk
        $categories = ProductCategory::factory(6)->create();

        foreach ($members->random(15) as $member) {
            Product::factory(random_int(1, 4))->create([
                'member_id' => $member->id,
                'category_id' => $categories->random()->id,
            ]);
        }

        // Transaksi kas umum
        Transaction::factory(30)->create([
            'member_id' => null,
        ]);

        Transaction::factory(10)->create()->each(function ($t) use ($members) {
            $t->update(['member_id' => $members->random()->id]);
        });

        // Rapat + keputusan
        Meeting::factory(8)->create()->each(function ($meeting) {
            MeetingDecision::factory(random_int(2, 4))->create([
                'meeting_id' => $meeting->id,
            ]);
        });
    }
}
