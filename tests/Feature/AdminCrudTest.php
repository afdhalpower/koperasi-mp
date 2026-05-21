<?php

namespace Tests\Feature;

use App\Models\Loan;
use App\Models\Member;
use App\Models\Meeting;
use App\Models\MeetingDecision;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Saving;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'test@admin.test',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);
    }

    public function test_non_admin_cannot_access_admin_area(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_dashboard_accessible(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard');
    }

    public function test_member_crud(): void
    {
        $this->actingAs($this->admin);

        // index
        $this->get(route('admin.members.index'))->assertOk()->assertSee('Anggota');

        // create
        $this->get(route('admin.members.create'))->assertOk();

        // store
        $data = [
            'member_number' => 'AGT-0001',
            'name' => 'Test Anggota',
            'nik' => '1234567890123456',
            'phone' => '08123456789',
            'address' => 'Jl. Test No. 1',
            'email' => 'test@anggota.test',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Jakarta',
            'gender' => 'male',
            'occupation' => 'Karyawan',
            'join_date' => '2025-01-01',
            'status' => 'active',
        ];
        $this->post(route('admin.members.store'), $data)
            ->assertRedirect(route('admin.members.index'));

        $member = Member::where('email', 'test@anggota.test')->first();
        $this->assertNotNull($member);

        // show
        $this->get(route('admin.members.show', $member))->assertOk()->assertSee('Test Anggota');

        // edit
        $this->get(route('admin.members.edit', $member))->assertOk();

        // update
        $this->put(route('admin.members.update', $member), ['name' => 'Updated'] + $data)
            ->assertRedirect(route('admin.members.index'));
        $this->assertEquals('Updated', $member->fresh()->name);

        // destroy
        $this->delete(route('admin.members.destroy', $member))
            ->assertRedirect(route('admin.members.index'));
        $this->assertNull($member->fresh());
    }

    public function test_saving_crud(): void
    {
        $this->actingAs($this->admin);
        $member = Member::factory()->create();

        $this->get(route('admin.savings.index'))->assertOk();
        $this->get(route('admin.savings.create'))->assertOk();

        $this->post(route('admin.savings.store'), [
            'member_id' => $member->id,
            'type' => 'pokok',
            'amount' => 50000,
            'date' => '2025-01-01',
        ])->assertRedirect(route('admin.savings.index'));

        $saving = Saving::first();
        $this->assertEquals(50000, $saving->amount);

        // test edit page is accessible
        $this->get(route('admin.savings.edit', $saving))->assertOk();

        $this->put(route('admin.savings.update', $saving), [
            'member_id' => $member->id,
            'type' => 'wajib',
            'amount' => 25000,
            'date' => '2025-01-01',
        ])->assertRedirect(route('admin.savings.index'));
        $this->assertEquals('wajib', $saving->fresh()->type);

        $this->delete(route('admin.savings.destroy', $saving))
            ->assertRedirect(route('admin.savings.index'));
        $this->assertNull($saving->fresh());
    }

    public function test_loan_crud_and_approval(): void
    {
        $this->actingAs($this->admin);
        $member = Member::factory()->create();

        $this->get(route('admin.loans.index'))->assertOk();
        $this->get(route('admin.loans.create'))->assertOk();

        // store loan (pending)
        $this->post(route('admin.loans.store'), [
            'member_id' => $member->id,
            'amount' => 1000000,
            'interest_rate' => 10,
            'tenor_months' => 12,
            'purpose' => 'Modal usaha',
        ])->assertSessionHas('success');

        $loan = Loan::first();
        $this->assertNotNull($loan);
        $this->assertEquals('pending', $loan->status);
        $this->assertEquals(1100000, $loan->total_repayment);

        // show
        $this->get(route('admin.loans.show', $loan))->assertOk();

        // edit
        $this->get(route('admin.loans.edit', $loan))->assertOk();

        // approve (generates installments via update)
        $this->put(route('admin.loans.update', $loan), [
            'member_id' => $member->id,
            'amount' => 1000000,
            'interest_rate' => 10,
            'tenor_months' => 12,
            'status' => 'approved',
            'purpose' => 'Modal usaha',
        ])->assertRedirect(route('admin.loans.show', $loan));

        $loan->fresh();
        $this->assertEquals('approved', $loan->fresh()->status);
        $this->assertNotNull($loan->fresh()->approved_at);
        $this->assertCount(12, $loan->fresh()->installments);

        // pay an installment
        $installment = $loan->fresh()->installments()->first();
        $this->post(route('admin.loans.installments.pay', [$loan, $installment]), [
            'amount' => $installment->amount,
            'paid_at' => now()->format('Y-m-d'),
        ])->assertRedirect();
        $this->assertEquals('paid', $installment->fresh()->status);
        $this->assertNotNull($installment->fresh()->paid_amount);

        // destroy
        $this->delete(route('admin.loans.destroy', $loan))
            ->assertRedirect(route('admin.loans.index'));
    }

    public function test_transaction_crud(): void
    {
        $this->actingAs($this->admin);
        $member = Member::factory()->create();

        $this->get(route('admin.transactions.index'))->assertOk();
        $this->get(route('admin.transactions.create'))->assertOk();

        $this->post(route('admin.transactions.store'), [
            'type' => 'income',
            'category' => 'Simpanan Pokok',
            'amount' => 100000,
            'date' => '2025-01-01',
            'description' => 'Test transaksi',
            'member_id' => $member->id,
        ])->assertRedirect(route('admin.transactions.index'));

        $t = Transaction::first();
        $this->assertEquals(100000, $t->amount);

        $this->get(route('admin.transactions.edit', $t))->assertOk();
        $this->put(route('admin.transactions.update', $t), [
            'type' => 'expense',
            'category' => 'ATK',
            'amount' => 50000,
            'date' => '2025-01-01',
            'description' => 'Updated',
        ])->assertRedirect(route('admin.transactions.index'));
        $this->assertEquals('expense', $t->fresh()->type);

        $this->delete(route('admin.transactions.destroy', $t))
            ->assertRedirect(route('admin.transactions.index'));
    }

    public function test_product_crud(): void
    {
        $this->actingAs($this->admin);
        $category = ProductCategory::factory()->create();
        $member = Member::factory()->create();

        $this->get(route('admin.products.index'))->assertOk();
        $this->get(route('admin.products.create'))->assertOk();

        $this->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'member_id' => $member->id,
            'name' => 'Produk Test',
            'description' => 'Test',
            'price' => 25000,
            'stock' => 10,
            'min_stock' => 2,
            'unit' => 'pcs',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::first();
        $this->assertEquals('Produk Test', $product->name);

        $this->get(route('admin.products.edit', $product))->assertOk();
        $this->put(route('admin.products.update', $product), [
            'category_id' => $category->id,
            'member_id' => $member->id,
            'name' => 'Produk Updated',
            'description' => 'Test',
            'price' => 30000,
            'stock' => 5,
            'min_stock' => 1,
            'unit' => 'pcs',
        ])->assertRedirect(route('admin.products.index'));
        $this->assertEquals('Produk Updated', $product->fresh()->name);

        $this->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));
    }

    public function test_meeting_and_decisions(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.meetings.index'))->assertOk();
        $this->get(route('admin.meetings.create'))->assertOk();

        $this->post(route('admin.meetings.store'), [
            'title' => 'Rapat Test',
            'date' => '2025-01-15',
            'location' => 'Kantor',
            'agenda' => 'Pembahasan SHU',
            'status' => 'scheduled',
        ])->assertRedirect(route('admin.meetings.index'));

        $meeting = Meeting::first();
        $this->assertEquals('Rapat Test', $meeting->title);

        $this->get(route('admin.meetings.show', $meeting))->assertOk();
        $this->get(route('admin.meetings.edit', $meeting))->assertOk();

        // add decision
        $this->post(route('admin.meetings.decisions.store', $meeting), [
            'decision' => 'Keputusan test',
            'pic' => 'Pengurus A',
            'deadline' => '2025-02-01',
            'status' => 'pending',
            'meeting_id' => $meeting->id,
        ])->assertRedirect(route('admin.meetings.show', $meeting));

        $decision = MeetingDecision::first();
        $this->assertNotNull($decision);

        // update decision
        $this->put(route('admin.meetings.decisions.update', [$meeting, $decision]), [
            'decision' => 'Updated',
            'pic' => 'Pengurus B',
            'deadline' => '2025-02-15',
            'status' => 'done',
            'meeting_id' => $meeting->id,
        ])->assertRedirect(route('admin.meetings.show', $meeting));
        $this->assertEquals('done', $decision->fresh()->status);

        // delete decision
        $this->delete(route('admin.meetings.decisions.destroy', [$meeting, $decision]))
            ->assertRedirect(route('admin.meetings.show', $meeting));

        // update meeting
        $this->put(route('admin.meetings.update', $meeting), [
            'title' => 'Rapat Updated',
            'date' => '2025-01-20',
            'status' => 'completed',
        ])->assertRedirect(route('admin.meetings.show', $meeting));

        $this->delete(route('admin.meetings.destroy', $meeting))
            ->assertRedirect(route('admin.meetings.index'));
    }

    public function test_report_pages_accessible(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.reports.members'))->assertOk();
        $this->get(route('admin.reports.savings'))->assertOk();
        $this->get(route('admin.reports.loans'))->assertOk();
        $this->get(route('admin.reports.transactions'))->assertOk();
        $this->get(route('admin.reports.shu'))->assertOk();
    }

    public function test_report_exports_return_download(): void
    {
        Member::factory()->create();
        Saving::factory()->create(['member_id' => 1]);
        Loan::factory()->approved()->create(['member_id' => 1]);

        $this->actingAs($this->admin);

        $this->get(route('admin.reports.members.pdf'))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->get(route('admin.reports.savings.pdf'))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->get(route('admin.reports.loans.pdf'))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->get(route('admin.reports.transactions.pdf'))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->get(route('admin.reports.shu.pdf'))->assertOk()->assertHeader('Content-Type', 'application/pdf');

        $this->get(route('admin.reports.members.excel'))->assertOk();
        $this->get(route('admin.reports.savings.excel'))->assertOk();
        $this->get(route('admin.reports.loans.excel'))->assertOk();
        $this->get(route('admin.reports.transactions.excel'))->assertOk();
        $this->get(route('admin.reports.shu.excel'))->assertOk();
    }

    public function test_report_filtering(): void
    {
        $this->actingAs($this->admin);

        // Create testing members
        $memberActive = Member::factory()->create(['name' => 'Budi Santoso', 'status' => 'active']);
        $memberInactive = Member::factory()->create(['name' => 'Siti Aminah', 'status' => 'inactive']);

        // Test member filtering by search name
        $response = $this->get(route('admin.reports.members', ['search' => 'Budi']));
        $response->assertOk();
        $response->assertSee('Budi Santoso');
        $response->assertDontSee('Siti Aminah');

        // Test member filtering by status
        $response = $this->get(route('admin.reports.members', ['status' => 'inactive']));
        $response->assertOk();
        $response->assertSee('Siti Aminah');
        $response->assertDontSee('Budi Santoso');

        // Create savings with unique notes
        Saving::factory()->create([
            'member_id' => $memberActive->id,
            'type' => 'pokok',
            'amount' => 100000,
            'date' => '2025-01-01',
            'notes' => 'Catatan Simpanan Pokok Budi',
        ]);
        Saving::factory()->create([
            'member_id' => $memberActive->id,
            'type' => 'wajib',
            'amount' => 50000,
            'date' => '2025-02-01',
            'notes' => 'Catatan Simpanan Wajib Budi',
        ]);

        // Test savings filtering by type
        $response = $this->get(route('admin.reports.savings', ['type' => 'pokok']));
        $response->assertOk();
        $response->assertSee('Catatan Simpanan Pokok Budi');
        $response->assertDontSee('Catatan Simpanan Wajib Budi');

        // Test savings filtering by date
        $response = $this->get(route('admin.reports.savings', ['date_from' => '2025-01-15']));
        $response->assertOk();
        $response->assertSee('Catatan Simpanan Wajib Budi');
        $response->assertDontSee('Catatan Simpanan Pokok Budi');

        // Create loans with unique amounts
        $loanPending = Loan::factory()->create([
            'member_id' => $memberActive->id,
            'amount' => 1111111,
            'status' => 'pending',
            'tenor_months' => 6,
        ]);
        $loanPaid = Loan::factory()->create([
            'member_id' => $memberActive->id,
            'amount' => 2222222,
            'status' => 'paid',
            'tenor_months' => 12,
        ]);

        // Test loans filtering by status
        $response = $this->get(route('admin.reports.loans', ['status' => 'pending']));
        $response->assertOk();
        $response->assertSee('Rp 1.111.111');
        $response->assertDontSee('Rp 2.222.222');

        // Test loans filtering by tenor
        $response = $this->get(route('admin.reports.loans', ['tenor' => 12]));
        $response->assertOk();
        $response->assertSee('Rp 2.222.222');
        $response->assertDontSee('Rp 1.111.111');

        // Create transactions with unique descriptions
        Transaction::factory()->create([
            'type' => 'income',
            'amount' => 150000,
            'date' => '2025-01-01',
            'description' => 'Deskripsi Kas Masuk Budi',
        ]);
        Transaction::factory()->create([
            'type' => 'expense',
            'amount' => 75000,
            'date' => '2025-02-01',
            'description' => 'Deskripsi Kas Keluar Budi',
        ]);

        // Test transactions filtering by type
        $response = $this->get(route('admin.reports.transactions', ['type' => 'income']));
        $response->assertOk();
        $response->assertSee('Deskripsi Kas Masuk Budi');
        $response->assertDontSee('Deskripsi Kas Keluar Budi');

        // Test transactions filtering by date
        $response = $this->get(route('admin.reports.transactions', ['date_from' => '2025-01-15']));
        $response->assertOk();
        $response->assertSee('Deskripsi Kas Keluar Budi');
        $response->assertDontSee('Deskripsi Kas Masuk Budi');
    }

    public function test_settings_page(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.settings.index'))->assertOk();
    }
}
