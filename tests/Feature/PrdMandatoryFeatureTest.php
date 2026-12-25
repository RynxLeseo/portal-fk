<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Registration;
use App\Models\User;
use App\Models\Webinar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Feature test wajib PRD bagian 12, satu metode untuk setiap butir.
 */
class PrdMandatoryFeatureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function registrationPayload(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Peserta PRD',
            'email' => 'peserta-prd@ujang.ac.id',
            'phone' => '081234567890',
            'institution' => 'Universitas Jagat Nusantara Gerhana',
            'participant_type' => 'tenaga_kesehatan',
        ];
    }

    private function openWebinar(array $overrides = []): Webinar
    {
        return Webinar::factory()->terbit()->create($overrides + [
            'starts_at' => now()->addDays(7)->setTime(9, 0),
            'ends_at' => now()->addDays(7)->setTime(12, 0),
            'registration_deadline' => now()->addDays(5)->setTime(23, 59),
            'quota' => 10,
        ]);
    }

    public function test_prd12_01_editor_mendapat_403_di_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();
        $target = User::factory()->editor()->create([
            'name' => 'Akun Sasaran',
        ]);

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.users.create'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.users.store'), [
                'name' => 'Tidak Boleh Dibuat',
                'email' => 'tidak-boleh@ujang.ac.id',
                'role' => 'editor',
                'password' => 'rahasia-baru',
                'password_confirmation' => 'rahasia-baru',
            ])
            ->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'tidak-boleh@ujang.ac.id']);

        $this->actingAs($editor)
            ->put(route('admin.users.update', $target), [
                'name' => 'Nama Hasil Ubah Paksa',
                'email' => $target->email,
                'role' => 'admin',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $target->id, 'name' => 'Akun Sasaran', 'role' => 'editor']);

        $this->actingAs($editor)
            ->delete(route('admin.users.destroy', $target))
            ->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    public function test_prd12_02_pengunjung_berhasil_mendaftar_webinar(): void
    {
        $webinar = $this->openWebinar();

        $this->assertGuest();

        $this->post(route('webinar.register.store', $webinar->slug), $this->registrationPayload())
            ->assertRedirect(route('webinar.show', $webinar->slug))
            ->assertSessionHas('status', 'Pendaftaran berhasil tercatat. Terima kasih telah mendaftar.');

        $this->assertDatabaseHas('registrations', [
            'webinar_id' => $webinar->id,
            'name' => 'Peserta PRD',
            'email' => 'peserta-prd@ujang.ac.id',
            'phone' => '081234567890',
            'institution' => 'Universitas Jagat Nusantara Gerhana',
            'participant_type' => 'tenaga_kesehatan',
            'status' => 'terdaftar',
        ]);

        $this->get(route('webinar.show', $webinar->slug))
            ->assertOk()
            ->assertSee('Pendaftaran berhasil tercatat.')
            ->assertSee('Sisa 9 dari 10 peserta');
    }

    public function test_prd12_03_email_ganda_ditolak(): void
    {
        $webinar = $this->openWebinar();

        $this->post(route('webinar.register.store', $webinar->slug), $this->registrationPayload())
            ->assertRedirect(route('webinar.show', $webinar->slug));

        $this->post(route('webinar.register.store', $webinar->slug), $this->registrationPayload([
            'name' => 'Pengirim Kedua',
            'email' => 'PESERTA-PRD@UJANG.AC.ID',
            'phone' => '089876543210',
            'institution' => 'Institusi Lain',
            'participant_type' => 'umum',
        ]))->assertSessionHasErrors('email');

        $this->assertSame(1, Registration::query()->where('webinar_id', $webinar->id)->count());
    }

    public function test_prd12_04_kuota_penuh_ditolak(): void
    {
        $webinar = $this->openWebinar(['quota' => 1]);

        Registration::factory()->terdaftar()->create([
            'webinar_id' => $webinar->id,
            'email' => 'pengisi-penuh@ujang.ac.id',
        ]);

        $this->get(route('webinar.show', $webinar->slug))
            ->assertOk()
            ->assertSee('Penuh')
            ->assertSee('Kuota webinar ini telah penuh.');

        $this->post(route('webinar.register.store', $webinar->slug), $this->registrationPayload())
            ->assertSessionHasErrors('pendaftaran');

        $this->assertDatabaseMissing('registrations', ['email' => 'peserta-prd@ujang.ac.id']);
        $this->assertSame(1, Registration::query()
            ->where('webinar_id', $webinar->id)
            ->where('status', 'terdaftar')
            ->count());
    }

    public function test_prd12_05_pendaftaran_setelah_batas_waktu_ditolak(): void
    {
        $webinar = $this->openWebinar([
            'starts_at' => now()->addDays(14)->setTime(9, 0),
            'ends_at' => now()->addDays(14)->setTime(12, 0),
            'registration_deadline' => now()->subDay()->setTime(23, 59),
        ]);

        $this->get(route('webinar.show', $webinar->slug))
            ->assertOk()
            ->assertSee('Ditutup');

        $this->post(route('webinar.register.store', $webinar->slug), $this->registrationPayload())
            ->assertSessionHasErrors('pendaftaran');

        $this->assertDatabaseMissing('registrations', ['webinar_id' => $webinar->id]);
    }

    public function test_prd12_06_berita_draf_tidak_tampil(): void
    {
        Post::factory()->berita()->terbit()->create([
            'title' => 'Berita Terbit PRD',
            'slug' => 'berita-terbit-prd',
        ]);
        $draft = Post::factory()->berita()->draf()->create([
            'title' => 'Berita Draf Rahasia PRD',
            'slug' => 'berita-draf-rahasia-prd',
        ]);

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee('Berita Terbit PRD')
            ->assertDontSee('Berita Draf Rahasia PRD');

        $this->get(route('berita.index', ['q' => 'Draf Rahasia']))
            ->assertOk()
            ->assertDontSee('Berita Draf Rahasia PRD')
            ->assertSee('tidak ditemukan');

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Berita Draf Rahasia PRD');

        $this->get(route('berita.show', $draft->slug))
            ->assertNotFound();
    }

    public function test_prd12_07_editor_mendapat_403_di_data_pendaftar(): void
    {
        $editor = User::factory()->editor()->create();
        $webinar = $this->openWebinar();
        $registration = Registration::factory()->terdaftar()->create([
            'webinar_id' => $webinar->id,
            'name' => 'Peserta Terlindungi PRD',
        ]);

        $this->actingAs($editor)
            ->get(route('admin.registrations.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.webinars.registrations.index', $webinar))
            ->assertForbidden();

        $this->actingAs($editor)
            ->patch(route('admin.registrations.update-status', $registration), ['status' => 'dibatalkan'])
            ->assertForbidden();

        $this->actingAs($editor)
            ->delete(route('admin.registrations.destroy', $registration))
            ->assertForbidden();

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'terdaftar',
        ]);
    }
}
