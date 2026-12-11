<?php

namespace Tests\Feature;

use App\Models\{Angkatan, ProgramKeahlian, Statistik, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatistikSumberTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function program(): ProgramKeahlian
    {
        return ProgramKeahlian::create([
            'nama' => 'RPL', 'kompetensi' => 'PPLG', 'jumlah_guru' => 12, 'jumlah_siswa' => 360,
        ]);
    }

    public function test_beranda_memakai_angka_live_bukan_angka_manual_lama(): void
    {
        $p = $this->program();
        Angkatan::create(['tahun' => 2024, 'nama' => 'Angkatan 2024']);
        Angkatan::create(['tahun' => 2025, 'nama' => 'Angkatan 2025']);
        // Angka tersimpan sengaja "salah" (236/6) seperti kasus nyata.
        Statistik::create(['label' => 'Siswa', 'nilai' => 236, 'sumber' => 'siswa', 'urutan' => 0]);
        Statistik::create(['label' => 'Guru', 'nilai' => 6, 'sumber' => 'guru', 'urutan' => 1]);
        Statistik::create(['label' => 'Angkatan', 'nilai' => 9, 'sumber' => 'angkatan', 'urutan' => 2]);
        Statistik::create(['label' => 'Penghargaan', 'nilai' => 45, 'sumber' => 'manual', 'urutan' => 3]);

        $html = $this->get(route('beranda'))->assertOk()->getContent();

        $this->assertStringContainsString('360', $html);   // dari Profil
        $this->assertStringContainsString('>12<', preg_replace('/\s+/', '', $html));
        $this->assertStringNotContainsString('236', $html);
        $this->assertStringContainsString('45', $html);      // manual tetap dipakai
    }

    public function test_nilai_berubah_otomatis_saat_data_sumber_berubah(): void
    {
        $p = $this->program();
        $row = Statistik::create(['label' => 'Siswa', 'nilai' => 0, 'sumber' => 'siswa']);
        $this->assertSame(360, $row->nilaiAktual());

        $p->update(['jumlah_siswa' => 400]);
        $this->assertSame(400, $row->fresh()->nilaiAktual());
    }

    public function test_admin_dapat_menyimpan_statistik_otomatis_tanpa_nilai(): void
    {
        $this->program();
        $admin = User::factory()->create(['username' => 'admin-uji', 'role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.statistik.store'), [
            'label' => 'Jumlah Siswa', 'sumber' => 'siswa', 'urutan' => 0, 'tampil' => 1,
        ])->assertRedirect(route('admin.statistik.index'));

        $row = Statistik::firstOrFail();
        $this->assertSame('siswa', $row->sumber);
        $this->assertSame(360, $row->nilaiAktual());
    }

    public function test_sumber_manual_wajib_punya_nilai_dan_sumber_harus_valid(): void
    {
        $admin = User::factory()->create(['username' => 'admin-uji', 'role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.statistik.store'), ['label' => 'X', 'sumber' => 'manual'])
            ->assertSessionHasErrors('nilai');
        $this->actingAs($admin)->post(route('admin.statistik.store'), ['label' => 'X', 'sumber' => 'asal', 'nilai' => 1])
            ->assertSessionHasErrors('sumber');
    }
}
