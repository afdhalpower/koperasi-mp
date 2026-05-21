<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_open_dashboard(): void
    {
        User::factory()->create([
            'email' => 'admin@koperasimerahputih.test',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'admin@koperasimerahputih.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard');
    }

    public function test_non_admin_cannot_login_to_admin_area(): void
    {
        User::factory()->create([
            'email' => 'anggota@example.test',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'anggota@example.test',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
