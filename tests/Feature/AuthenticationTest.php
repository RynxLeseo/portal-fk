<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_saat_membuka_dashboard(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_halaman_login_tanpa_lupa_kata_sandi_ingat_perangkat_dan_registrasi(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Email')
            ->assertSee('Kata Sandi')
            ->assertDontSee('Lupa kata sandi')
            ->assertDontSee('Ingat perangkat')
            ->assertDontSee('Lupa kata sandi?')
            ->assertDontSee('name="remember"', false);
    }

    public function test_admin_dan_editor_bisa_login_dan_melihat_dashboard(): void
    {
        foreach ([User::ROLE_ADMIN, User::ROLE_EDITOR] as $role) {
            $user = User::factory()->{$role}()->create();

            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ])->assertRedirect(route('admin.dashboard'));

            $this->assertAuthenticatedAs($user);

            $this->get(route('admin.dashboard'))
                ->assertOk()
                ->assertSee($user->name)
                ->assertSee($role === User::ROLE_ADMIN ? 'Administrator' : 'Editor');

            auth()->logout();
        }
    }

    public function test_kredensial_salah_ditolak(): void
    {
        $user = User::factory()->admin()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_terkunci_setelah_lima_percobaan_gagal(): void
    {
        $user = User::factory()->admin()->create();

        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'salah-'.$i,
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertStringContainsString(
            'Terlalu banyak percobaan',
            session('errors')->first('email')
        );
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $user = User::factory()->editor()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_gate_berdasarkan_role(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $this->assertTrue($admin->can('access-admin'));
        $this->assertTrue($admin->can('manage-posts'));
        $this->assertTrue($admin->can('manage-users'));
        $this->assertTrue($admin->can('manage-webinars'));
        $this->assertTrue($admin->can('manage-registrations'));
        $this->assertTrue($admin->can('manage-content'));

        $this->assertTrue($editor->can('access-admin'));
        $this->assertTrue($editor->can('manage-posts'));
        $this->assertFalse($editor->can('manage-users'));
        $this->assertFalse($editor->can('manage-webinars'));
        $this->assertFalse($editor->can('manage-registrations'));
        $this->assertFalse($editor->can('manage-content'));
    }

    public function test_sidebar_dan_dashboard_menyesuaikan_role(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pengguna')
            ->assertSee('Hero Slider')
            ->assertSee('Sambutan Dekan')
            ->assertSee('Visi &amp; Misi', false)
            ->assertSee('Program Studi')
            ->assertSee('Fasilitas')
            ->assertSee('Pendaftar Webinar')
            ->assertSee('Tautan Sistem Informasi')
            ->assertSee('Webinar Mendatang');

        $editor = User::factory()->editor()->create();
        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Berita Terbit')
            ->assertDontSee('Pendaftar Webinar')
            ->assertDontSee('Pengguna')
            ->assertDontSee('Webinar Mendatang');
    }

    public function test_seeder_membuat_akun_dari_config(): void
    {
        config([
            'portal.admin' => [
                'name' => 'Admin Uji',
                'email' => 'admin-uji@ujang.ac.id',
                'password' => 'rahasia-admin-uji',
            ],
            'portal.editor' => [
                'name' => 'Editor Uji',
                'email' => 'editor-uji@ujang.ac.id',
                'password' => 'rahasia-editor-uji',
            ],
        ]);

        (new UserSeeder)->run();

        $this->assertDatabaseHas('users', [
            'email' => 'admin-uji@ujang.ac.id',
            'role' => User::ROLE_ADMIN,
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'editor-uji@ujang.ac.id',
            'role' => User::ROLE_EDITOR,
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin-uji@ujang.ac.id',
            'password' => 'rahasia-admin-uji',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_dengan_huruf_besar_pada_email(): void
    {
        $user = User::factory()->admin()->create(['email' => 'admin-huruf-besar@ujang.ac.id']);

        $this->post(route('login.store'), [
            'email' => 'ADMIN-HURUF-BESAR@UJANG.AC.ID',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }
}
