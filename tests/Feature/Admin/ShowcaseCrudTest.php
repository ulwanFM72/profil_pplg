<?php

namespace Tests\Feature\Admin;

use App\Models\{Showcase, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowcaseCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['username' => 'admin-uji', 'role' => 'admin']);
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'judul' => 'Website Resmi Sekolah',
            'kategori' => 'Website Sekolah',
            'deskripsi' => 'Portal informasi sekolah.',
            'url_demo' => 'https://contoh.sch.id',
            'teknologi' => 'Laravel, Vue.js, Laravel, MySQL',
            'pembuat' => 'Tim Web',
            'tahun' => 2026,
            'unggulan' => '1',
            'urutan' => 1,
            'status' => 'tampil',
        ], $override);
    }

    public function test_admin_dapat_melihat_daftar_showcase(): void
    {
        Showcase::factory()->create(['judul' => 'Karya Daftar Uji']);

        $this->actingAs($this->admin)->get(route('admin.showcase.index'))->assertOk()->assertSee('Karya Daftar Uji');
    }

    public function test_tamu_tidak_bisa_membuka_dashboard_showcase(): void
    {
        $this->get(route('admin.showcase.index'))->assertRedirect();
    }

    public function test_admin_dapat_menambah_showcase_dengan_slug_dan_teknologi_unik(): void
    {
        $this->actingAs($this->admin)->post(route('admin.showcase.store'), $this->payload())
            ->assertRedirect(route('admin.showcase.index'));

        $row = Showcase::firstOrFail();
        $this->assertSame('website-resmi-sekolah', $row->slug);
        $this->assertSame(['Laravel', 'Vue.js', 'MySQL'], $row->teknologi);
        $this->assertTrue($row->unggulan);
    }

    public function test_slug_unik_bila_judul_sama(): void
    {
        $this->actingAs($this->admin)->post(route('admin.showcase.store'), $this->payload());
        $this->actingAs($this->admin)->post(route('admin.showcase.store'), $this->payload());

        $this->assertSame(['website-resmi-sekolah', 'website-resmi-sekolah-2'], Showcase::orderBy('id')->pluck('slug')->all());
    }

    public function test_validasi_judul_kategori_dan_url(): void
    {
        $this->actingAs($this->admin)->post(route('admin.showcase.store'), $this->payload([
            'judul' => '', 'kategori' => 'Asal', 'url_demo' => 'javascript:alert(1)',
        ]))->assertSessionHasErrors(['judul', 'kategori', 'url_demo']);

        $this->assertDatabaseCount('showcase', 0);
    }

    public function test_admin_dapat_mengubah_showcase(): void
    {
        $row = Showcase::factory()->create(['judul' => 'Lama']);

        $this->actingAs($this->admin)->get(route('admin.showcase.edit', $row->id))->assertOk()->assertSee('Lama');
        $this->actingAs($this->admin)->put(route('admin.showcase.update', $row->id), $this->payload(['judul' => 'Baru', 'unggulan' => '0']))
            ->assertRedirect(route('admin.showcase.index'));

        $this->assertSame('Baru', $row->fresh()->judul);
        $this->assertFalse($row->fresh()->unggulan);
    }

    public function test_admin_dapat_menghapus_showcase_soft_delete_dan_hilang_dari_publik(): void
    {
        $row = Showcase::factory()->create(['judul' => 'Akan Dihapus']);

        $this->actingAs($this->admin)->delete(route('admin.showcase.destroy', $row->id))->assertRedirect();

        $this->assertSoftDeleted('showcase', ['id' => $row->id]);
        $this->get(route('showcase.index'))->assertDontSee('Akan Dihapus');
    }

    public function test_editor_tidak_boleh_menghapus_showcase(): void
    {
        $row = Showcase::factory()->create();
        $editor = User::factory()->create(['username' => 'editor-uji', 'role' => 'editor']);

        $this->actingAs($editor)->delete(route('admin.showcase.destroy', $row->id))->assertForbidden();
    }

    public function test_dashboard_menampilkan_kartu_showcase(): void
    {
        Showcase::factory()->count(2)->create();

        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Showcase');
    }
}
