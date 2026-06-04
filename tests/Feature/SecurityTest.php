<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Tamu (guest) diarahkan kembali ke login jika mengakses halaman terproteksi.
     */
    public function test_guest_is_redirected_to_login_for_protected_routes(): void
    {
        // Akses admin dashboard
        $responseAdmin = $this->get(route('admin.dashboard'));
        $responseAdmin->assertRedirect(route('login'));

        // Akses user dashboard
        $responseUser = $this->get(route('user.dashboard'));
        $responseUser->assertRedirect(route('login'));
    }

    /**
     * Pelanggan (role user) dilarang mengakses route admin.
     */
    public function test_regular_user_cannot_access_admin_routes(): void
    {
        // Buat user dengan role 'user' secara temporary
        $user = User::factory()->create([
            'username' => 'temp_user_test',
            'role' => 'user',
        ]);

        // Autentikasi sebagai user
        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        // Harus mengembalikan status 403 Forbidden
        $response->assertStatus(403);
    }

    /**
     * Administrator (role admin) dilarang mengakses route user/pelanggan.
     */
    public function test_admin_cannot_access_user_routes(): void
    {
        // Buat user dengan role 'admin' secara temporary
        $admin = User::factory()->create([
            'username' => 'temp_admin_test',
            'role' => 'admin',
        ]);

        // Autentikasi sebagai admin
        $response = $this->actingAs($admin)->get(route('user.dashboard'));

        // Harus mengembalikan status 403 Forbidden
        $response->assertStatus(403);
    }
}
