<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\Webinar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WebinarPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_kalender_bulan_berjalan_dan_navigasi_bulan(): void
    {
        $currentMonth = now()->startOfMonth();

        Webinar::factory()->terbit()->create([
            'title' => 'Webinar Bulan Berjalan',
            'slug' => 'webinar-bulan-berjalan',
            'starts_at' => $currentMonth->copy()->addDays(5)->setTime(9, 0),
            'ends_at' => $currentMonth->copy()->addDays(5)->setTime(12, 0),
            'registration_deadline' => $currentMonth->copy()->addDays(3)->setTime(23, 59),
        ]);
        Webinar::factory()->draf()->create([
            'title' => 'Webinar Draf Kalender',
            'slug' => 'webinar-draf-kalender',
            'starts_at' => $currentMonth->copy()->addDays(6)->setTime(9, 0),
        ]);
        Webinar::factory()->terbit()->create([
            'title' => 'Webinar Bulan Berikutnya',
            'slug' => 'webinar-bulan-berikutnya',
            'starts_at' => $currentMonth->copy()->addMonth()->addDays(2)->setTime(9, 0),
            'registration_deadline' => $currentMonth->copy()->addMonth()->setTime(23, 59),
        ]);

        $this->get(route('webinar.index'))
            ->assertOk()
            ->assertSee('Webinar Bulan Berjalan')
            ->assertDontSee('Webinar Draf Kalender')
            ->assertDontSee('Webinar Bulan Berikutnya')
            ->assertSee($currentMonth->copy()->locale('id')->translatedFormat('F Y'));

        $nextMonth = $currentMonth->copy()->addMonth();
        $this->get(route('webinar.index', ['bulan' => $nextMonth->format('Y-m')]))
            ->assertOk()
            ->assertSee('Webinar Bulan Berikutnya')
            ->assertSee(route('webinar.index', ['bulan' => $currentMonth->format('Y-m')]), false)
            ->assertSee(route('webinar.index', ['bulan' => $nextMonth->copy()->addMonth()->format('Y-m')]), false);
    }

    #[DataProvider('invalidMonthProvider')]
    public function test_parameter_bulan_tidak_valid_jatuh_ke_bulan_berjalan(string $bulan): void
    {
        $currentMonth = now()->startOfMonth();

        Webinar::factory()->terbit()->create([
            'title' => 'Webinar Bulan Berjalan',
            'slug' => 'webinar-bulan-berjalan',
            'starts_at' => $currentMonth->copy()->addDays(5)->setTime(9, 0),
            'registration_deadline' => $currentMonth->copy()->addDays(3)->setTime(23, 59),
        ]);

        $this->get(route('webinar.index', ['bulan' => $bulan]))
            ->assertOk()
            ->assertSee('Webinar Bulan Berjalan');
    }

    public static function invalidMonthProvider(): array
    {
        return [
            'teks bebas' => ['abc'],
            'bulan 13' => ['2026-13'],
            'satu digit' => ['2026-2'],
            'tanggal lengkap' => ['2026-02-30'],
            'nol enam digit' => ['202613'],
        ];
    }

    public function test_detail_webinar_dibuka_menampilkan_sisa_kuota_batas_dan_form(): void
    {
        $webinar = Webinar::factory()->terbit()->create([
            'title' => 'Webinar Terbuka Uji',
            'slug' => 'webinar-terbuka-uji',
            'starts_at' => now()->addDays(7)->setTime(9, 0),
            'ends_at' => now()->addDays(7)->setTime(12, 0),
            'registration_deadline' => now()->addDays(5)->setTime(23, 59),
            'quota' => 10,
        ]);

        Registration::factory()->terdaftar()->create(['webinar_id' => $webinar->id]);
        Registration::factory()->dibatalkan()->create(['webinar_id' => $webinar->id]);

        $response = $this->get(route('webinar.show', $webinar->slug));

        $response->assertOk()
            ->assertSee('Dibuka')
            ->assertSee('Sisa 9 dari 10 peserta')
            ->assertSee($webinar->registration_deadline->locale('id')->translatedFormat('l, d F Y'))
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="phone"', false)
            ->assertSee('name="institution"', false)
            ->assertSee('name="participant_type"', false)
            ->assertSee('value="mahasiswa"', false)
            ->assertSee('value="dokter"', false)
            ->assertSee('value="tenaga_kesehatan"', false)
            ->assertSee('value="umum"', false)
            ->assertSee('Tenaga Kesehatan')
            ->assertDontSee('SKP')
            ->assertDontSee('Moderator')
            ->assertDontSee('Sertifikat');
    }

    public function test_label_status_penuh_ditutup_dan_selesai(): void
    {
        $full = Webinar::factory()->terbit()->create([
            'title' => 'Webinar Penuh Uji',
            'slug' => 'webinar-penuh-uji',
            'starts_at' => now()->addDays(6)->setTime(9, 0),
            'registration_deadline' => now()->addDays(4)->setTime(23, 59),
            'quota' => 1,
        ]);
        Registration::factory()->terdaftar()->create(['webinar_id' => $full->id]);

        $closed = Webinar::factory()->terbit()->create([
            'title' => 'Webinar Ditutup Uji',
            'slug' => 'webinar-ditutup-uji',
            'starts_at' => now()->addDays(10)->setTime(9, 0),
            'registration_deadline' => now()->subDay()->setTime(23, 59),
            'quota' => 10,
        ]);

        $finished = Webinar::factory()->terbit()->selesai()->create([
            'title' => 'Webinar Selesai Uji',
            'slug' => 'webinar-selesai-uji',
        ]);

        $this->get(route('webinar.show', $full->slug))
            ->assertOk()->assertSee('Penuh')->assertSee('Kuota telah penuh');

        $this->get(route('webinar.show', $closed->slug))
            ->assertOk()->assertSee('Ditutup')->assertSee('Batas waktu pendaftaran telah lewat');

        $this->get(route('webinar.show', $finished->slug))
            ->assertOk()->assertSee('Selesai')->assertSee('sudah berlangsung');

        foreach ([
            [$full, 'Penuh'],
            [$closed, 'Ditutup'],
            [$finished, 'Selesai'],
        ] as [$webinar, $label]) {
            $this->get(route('webinar.index', ['bulan' => $webinar->starts_at->format('Y-m')]))
                ->assertOk()
                ->assertSee($webinar->title)
                ->assertSee($label);
        }
    }

    public function test_detail_webinar_draf_menghasilkan_404(): void
    {
        $draft = Webinar::factory()->draf()->create([
            'title' => 'Webinar Draf Detail',
            'slug' => 'webinar-draf-detail',
        ]);

        $this->get(route('webinar.show', $draft->slug))->assertNotFound();
        $this->get(route('webinar.show', 'slug-tidak-ada'))->assertNotFound();
    }

    public function test_kuota_kosong_tampil_tidak_terbatas(): void
    {
        $webinar = Webinar::factory()->terbit()->create([
            'title' => 'Webinar Tanpa Kuota',
            'slug' => 'webinar-tanpa-kuota',
            'starts_at' => now()->addDays(8)->setTime(9, 0),
            'registration_deadline' => now()->addDays(6)->setTime(23, 59),
            'quota' => null,
        ]);

        $this->get(route('webinar.show', $webinar->slug))
            ->assertOk()
            ->assertSee('Kuota tidak terbatas');
    }
}
