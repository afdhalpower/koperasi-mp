<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Saving;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShuDistributionTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'test@admin.test',
            'is_admin' => true,
        ]);
    }

    public function test_admin_can_view_shu_page_and_distribution_form(): void
    {
        $this->actingAs($this->admin);

        // Make sure SHU page renders successfully
        $response = $this->get(route('admin.reports.shu'));
        $response->assertOk();
        $response->assertSee('Estimasi Sisa Hasil Usaha (SHU)');
    }

    public function test_shu_distribution_calculates_and_distributes_proportionally(): void
    {
        $this->actingAs($this->admin);

        // Create active members
        $memberA = Member::factory()->create(['status' => 'active', 'name' => 'Anggota A']);
        $memberB = Member::factory()->create(['status' => 'active', 'name' => 'Anggota B']);
        $memberC = Member::factory()->create(['status' => 'inactive', 'name' => 'Anggota C']); // Inactive should NOT get SHU

        // Give them savings to create a proportion
        // Total savings of active members = 100k + 300k = 400k
        Saving::create([
            'member_id' => $memberA->id,
            'type' => 'pokok',
            'amount' => 100000,
            'date' => now()->toDateString(),
        ]);
        Saving::create([
            'member_id' => $memberB->id,
            'type' => 'sukarela',
            'amount' => 300000,
            'date' => now()->toDateString(),
        ]);
        Saving::create([
            'member_id' => $memberC->id,
            'type' => 'wajib',
            'amount' => 100000,
            'date' => now()->toDateString(),
        ]);

        // Post SHU distribution of Rp 1.000.000
        // Member A proportion = 100k / 400k = 0.25 -> Share = Rp 250.000
        // Member B proportion = 300k / 400k = 0.75 -> Share = Rp 750.000
        // Member C gets Rp 0 (inactive)
        $response = $this->post(route('admin.reports.shu.distribute'), [
            'amount' => 1000000,
        ]);

        $response->assertRedirect(route('admin.reports.shu'));
        $response->assertSessionHas('success');

        // Check A got 250k
        $this->assertDatabaseHas('savings', [
            'member_id' => $memberA->id,
            'type' => 'sukarela',
            'amount' => 250000,
            'notes' => 'Pembagian SHU Tahun ' . now()->format('Y') . ' (Proporsional Simpanan)',
        ]);

        // Check B got 750k
        $this->assertDatabaseHas('savings', [
            'member_id' => $memberB->id,
            'type' => 'sukarela',
            'amount' => 750000,
            'notes' => 'Pembagian SHU Tahun ' . now()->format('Y') . ' (Proporsional Simpanan)',
        ]);

        // Check C got 0 (no new savings added)
        $this->assertDatabaseMissing('savings', [
            'member_id' => $memberC->id,
            'type' => 'sukarela',
            'notes' => 'Pembagian SHU Tahun ' . now()->format('Y') . ' (Proporsional Simpanan)',
        ]);

        // Check balancing expense transaction is created
        $this->assertDatabaseHas('transactions', [
            'type' => 'expense',
            'category' => 'lainnya',
            'amount' => 1000000,
            'description' => 'Pembagian SHU Tahun ' . now()->format('Y') . ' kepada 2 anggota aktif',
        ]);
    }
}
