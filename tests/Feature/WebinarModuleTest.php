<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\User;
use App\Models\Webinar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebinarModuleTest extends TestCase
{
    use RefreshDatabase;

    private string $png;

    protected function setUp(): void
    {
        parent::setUp();

        $this->png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII=');
    }

    /**
     * @return array<string, mixed>
     */
    private function webinarPayload(array $overrides = []): array
    {
        $startsAt = now()->addDays(7)->setTime(9, 0);

        return $overrides + [
            'title' => 'Webinar Admin Uji',
            'description' => '<p>Deskripsi webinar uji.</p>',
            'speaker' => 'dr. Pembicara Uji',
            'starts_at' => $startsAt->format('Y-m-d\TH:i'),
            'ends_at' => $startsAt->copy()->addHours(3)->format('Y-m-d\TH:i'),
            'location' => 'Daring (Zoom)',
            'quota' => 10,
            'registration_deadline' => $startsAt->copy()->subDays(2)->format('Y-m-d\TH:i'),
            'is_published' => '1',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function registrationPayload(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Peserta Uji',
            'email' => 'peserta-uji@ujang.ac.id',
            'phone' => '081234567890',
            'institution' => 'Universitas Jagat Nusantara Gerhana',
            'participant_type' => 'mahasiswa',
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

    public function test_admin_dapat_membuat_mengubah_dan_menghapus_webinar_dengan_poster(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.webinars.store'), $this->webinarPayload([
                'poster' => UploadedFile::fake()->createWithContent('poster.png', $this->png),
            ]))
            ->assertRedirect(route('admin.webinars.index'));

        $webinar = Webinar::query()->where('slug', 'webinar-admin-uji')->firstOrFail();
        $this->assertNotEmpty($webinar->poster);
        Storage::disk($disk)->assertExists($webinar->poster);

        $oldPoster = $webinar->poster;

        $this->actingAs($admin)
            ->put(route('admin.webinars.update', $webinar), $this->webinarPayload([
                'title' => 'Webinar Admin Diubah',
                'poster' => UploadedFile::fake()->createWithContent('poster-baru.png', $this->png),
            ]))
            ->assertRedirect(route('admin.webinars.index'));

        $webinar->refresh();
        $this->assertSame('webinar-admin-diubah', $webinar->slug);
        Storage::disk($disk)->assertExists($webinar->poster);
        Storage::disk($disk)->assertMissing($oldPoster);

        Registration::factory()->terdaftar()->create(['webinar_id' => $webinar->id]);
        $poster = $webinar->poster;

        $this->actingAs($admin)
            ->delete(route('admin.webinars.destroy', $webinar))
            ->assertRedirect(route('admin.webinars.index'));

        $this->assertDatabaseMissing('webinars', ['id' => $webinar->id]);
        $this->assertDatabaseMissing('registrations', ['webinar_id' => $webinar->id]);
        Storage::disk($disk)->assertMissing($poster);
    }

    public function test_validasi_webinar_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.webinars.store'), $this->webinarPayload([
                'title' => 'Webinar Batas Tidak Valid',
                'registration_deadline' => now()->addDays(9)->format('Y-m-d\TH:i'),
            ]))
            ->assertSessionHasErrors('registration_deadline');
        $this->assertDatabaseMissing('webinars', ['title' => 'Webinar Batas Tidak Valid']);

        $this->actingAs($admin)
            ->post(route('admin.webinars.store'), $this->webinarPayload([
                'title' => 'Webinar Kuota Nol',
                'quota' => 0,
            ]))
            ->assertSessionHasErrors('quota');
        $this->assertDatabaseMissing('webinars', ['title' => 'Webinar Kuota Nol']);

        $this->actingAs($admin)
            ->post(route('admin.webinars.store'), $this->webinarPayload([
                'title' => 'Webinar Poster Salah',
                'poster' => UploadedFile::fake()->create('poster.txt', 10, 'text/plain'),
            ]))
            ->assertSessionHasErrors('poster');
        $this->assertDatabaseMissing('webinars', ['title' => 'Webinar Poster Salah']);
    }

    public function test_editor_ditolak_403_dari_webinar_dan_pendaftar(): void
    {
        $editor = User::factory()->editor()->create();
        $webinar = $this->openWebinar();
        $registration = Registration::factory()->terdaftar()->create(['webinar_id' => $webinar->id]);

        $this->actingAs($editor)->get(route('admin.webinars.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.webinars.create'))->assertForbidden();
        $this->actingAs($editor)
            ->post(route('admin.webinars.store'), $this->webinarPayload())->assertForbidden();
        $this->actingAs($editor)->get(route('admin.webinars.registrations.index', $webinar))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.registrations.index'))->assertForbidden();
        $this->actingAs($editor)
            ->patch(route('admin.registrations.update-status', $registration), ['status' => 'dibatalkan'])
            ->assertForbidden();
        $this->actingAs($editor)
            ->delete(route('admin.registrations.destroy', $registration))->assertForbidden();

        $this->assertDatabaseHas('registrations', ['id' => $registration->id, 'status' => 'terdaftar']);
    }

    public function test_pengunjung_berhasil_mendaftar_dan_melihat_pesan_sukses(): void
    {
        $webinar = $this->openWebinar();

        $this->post(route('webinar.register.store', $webinar->slug), $this->registrationPayload())
            ->assertRedirect(route('webinar.show', $webinar->slug))
            ->assertSessionHas('status', 'Pendaftaran berhasil tercatat. Terima kasih telah mendaftar.');

        $this->assertDatabaseHas('registrations', [
            'webinar_id' => $webinar->id,
            'email' => 'peserta-uji@ujang.ac.id',
            'participant_type' => 'mahasiswa',
            'status' => 'terdaftar',
        ]);

        $this->get(route('webinar.show', $webinar->slug))
            ->assertOk()
            ->assertSee('Pendaftaran berhasil tercatat.');
    }

    public function test_validasi_form_pendaftaran(): void
    {
        $webinar = $this->openWebinar();

        $this->post(route('webinar.register.store', $webinar->slug), [
            'name' => '',
            'email' => 'bukan-email',
            'phone' => 'abc',
            'institution' => '',
            'participant_type' => 'alien',
        ])->assertSessionHasErrors(['name', 'email', 'phone', 'institution', 'participant_type']);

        $this->assertSame(0, Registration::query()->count());
    }

    public function test_email_ganda_ditolak_dan_email_sama_di_webinar_lain_boleh(): void
    {
        $webinar = $this->openWebinar();
        $otherWebinar = $this->openWebinar();

        $this->post(route('webinar.register.store', $webinar->slug), $this->registrationPayload())
            ->assertRedirect(route('webinar.show', $webinar->slug));

        $this->post(route('webinar.register.store', $webinar->slug), $this->registrationPayload(['name' => 'Nama Lain']))
            ->assertSessionHasErrors('email');
        $this->assertSame(1, Registration::query()->where('webinar_id', $webinar->id)->count());

        $this->post(route('webinar.register.store', $otherWebinar->slug), $this->registrationPayload())
            ->assertRedirect(route('webinar.show', $otherWebinar->slug));
        $this->assertDatabaseHas('registrations', [
            'webinar_id' => $otherWebinar->id,
            'email' => 'peserta-uji@ujang.ac.id',
        ]);
    }

    public function test_kuota_penuh_ditolak_dan_pendaftar_dibatalkan_tidak_mengurangi_kuota(): void
    {
        $webinar = $this->openWebinar(['quota' => 1]);

        Registration::factory()->dibatalkan()->create([
            'webinar_id' => $webinar->id,
            'email' => 'sudah-dibatalkan@ujang.ac.id',
        ]);

        $this->post(route('webinar.register.store', $webinar->slug), $this->registrationPayload())
            ->assertRedirect(route('webinar.show', $webinar->slug));
        $this->assertSame(1, Registration::query()
            ->where('webinar_id', $webinar->id)
            ->where('status', 'terdaftar')
            ->count());

        $this->post(route('webinar.register.store', $webinar->slug), $this->registrationPayload([
            'email' => 'peserta-lain@ujang.ac.id',
        ]))->assertSessionHasErrors('pendaftaran');

        $this->assertSame(2, Registration::query()->where('webinar_id', $webinar->id)->count());
    }

    public function test_batas_pendaftaran_dan_webinar_selesai_ditolak(): void
    {
        $closed = $this->openWebinar([
            'starts_at' => now()->addDays(14)->setTime(9, 0),
            'registration_deadline' => now()->subDay()->setTime(23, 59),
        ]);

        $this->post(route('webinar.register.store', $closed->slug), $this->registrationPayload())
            ->assertSessionHasErrors('pendaftaran');
        $this->assertDatabaseMissing('registrations', ['webinar_id' => $closed->id]);

        $finished = Webinar::factory()->terbit()->selesai()->create();

        $this->post(route('webinar.register.store', $finished->slug), $this->registrationPayload([
            'email' => 'terlambat@ujang.ac.id',
        ]))->assertSessionHasErrors('pendaftaran');
        $this->assertDatabaseMissing('registrations', ['webinar_id' => $finished->id]);
    }

    public function test_pendaftaran_draf_menghasilkan_404(): void
    {
        $draft = Webinar::factory()->draf()->create([
            'starts_at' => now()->addDays(7)->setTime(9, 0),
            'registration_deadline' => now()->addDays(5)->setTime(23, 59),
        ]);

        $this->post(route('webinar.register.store', $draft->slug), $this->registrationPayload())
            ->assertNotFound();

        $this->assertDatabaseMissing('registrations', ['webinar_id' => $draft->id]);
    }

    public function test_form_dibatasi_lima_kali_per_menit(): void
    {
        $webinar = $this->openWebinar(['quota' => null]);

        foreach (range(1, 5) as $number) {
            $this->post(route('webinar.register.store', $webinar->slug), $this->registrationPayload([
                'email' => 'peserta-terbatas-'.$number.'@ujang.ac.id',
            ]))->assertRedirect(route('webinar.show', $webinar->slug));
        }

        $this->post(route('webinar.register.store', $webinar->slug), $this->registrationPayload([
            'email' => 'peserta-terbatas-6@ujang.ac.id',
        ]))->assertStatus(429);

        $this->assertSame(5, Registration::query()->where('webinar_id', $webinar->id)->count());
    }

    public function test_admin_melihat_menyaring_mengubah_status_dan_menghapus_pendaftar(): void
    {
        $admin = User::factory()->admin()->create();
        $webinar = $this->openWebinar(['title' => 'Webinar Pendaftar Uji']);
        $otherWebinar = $this->openWebinar(['title' => 'Webinar Lain Uji']);

        $registration = Registration::factory()->terdaftar()->create([
            'webinar_id' => $webinar->id,
            'name' => 'Peserta Admin Uji',
            'email' => 'peserta-admin@ujang.ac.id',
            'created_at' => now()->subDay(),
        ]);
        Registration::factory()->terdaftar()->create([
            'webinar_id' => $otherWebinar->id,
            'name' => 'Peserta Webinar Lain',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.webinars.registrations.index', $webinar))
            ->assertOk()
            ->assertSee('Peserta Admin Uji')
            ->assertSee('Konfirmasi Hapus')
            ->assertDontSee('Peserta Webinar Lain');

        $this->actingAs($admin)
            ->get(route('admin.registrations.index', ['q' => 'Peserta Admin']))
            ->assertOk()
            ->assertSee('Peserta Admin Uji')
            ->assertDontSee('Peserta Webinar Lain');

        $this->actingAs($admin)
            ->patch(route('admin.registrations.update-status', $registration), ['status' => 'dibatalkan'])
            ->assertRedirect();
        $this->assertDatabaseHas('registrations', ['id' => $registration->id, 'status' => 'dibatalkan']);

        $this->actingAs($admin)
            ->patch(route('admin.registrations.update-status', $registration), ['status' => 'tidak-valid'])
            ->assertSessionHasErrors('status');

        $this->actingAs($admin)
            ->delete(route('admin.registrations.destroy', $registration))
            ->assertRedirect();
        $this->assertDatabaseMissing('registrations', ['id' => $registration->id]);
    }

    public function test_paginasi_pendaftar(): void
    {
        $admin = User::factory()->admin()->create();
        $webinar = $this->openWebinar();

        foreach (range(1, 11) as $number) {
            Registration::factory()->terdaftar()->create([
                'webinar_id' => $webinar->id,
                'name' => 'Pendaftar Ke-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                'created_at' => now()->subMinutes(20 - $number),
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.registrations.index', ['webinar_id' => $webinar->id]))
            ->assertOk()
            ->assertSee('Pendaftar Ke-11')
            ->assertDontSee('Pendaftar Ke-01');

        $this->actingAs($admin)
            ->get(route('admin.registrations.index', ['webinar_id' => $webinar->id, 'page' => 2]))
            ->assertOk()
            ->assertSee('Pendaftar Ke-01')
            ->assertDontSee('Pendaftar Ke-11');
    }

    public function test_filter_webinar_id_non_numerik_tidak_error(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.registrations.index', ['webinar_id' => 'bukan-angka']))
            ->assertOk();
    }
}
