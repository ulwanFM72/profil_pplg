<?php

namespace Tests\Feature\Public;

use App\Models\{Showcase};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowcasePagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_hanya_karya_berstatus_tampil_yang_muncul(): void
    {
        Showcase::factory()->create(['judul' => 'Karya Publik']);
        Showcase::factory()->create(['judul' => 'Karya Rahasia', 'status' => 'draft']);

        $this->get(route('showcase.index'))->assertOk()->assertSee('Karya Publik')->assertDontSee('Karya Rahasia');
    }

    public function test_carousel_hanya_berisi_karya_unggulan(): void
    {
        Showcase::factory()->create(['judul' => 'Si Unggulan', 'unggulan' => true]);
        Showcase::factory()->create(['judul' => 'Si Biasa', 'unggulan' => false]);

        $html = $this->get(route('showcase.index'))->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'data-carousel-slide'));
        $this->assertStringContainsString('Si Unggulan', $html);
        $this->assertStringContainsString('Si Biasa', $html);
    }

    public function test_filter_kategori_bekerja_dan_menyembunyikan_carousel(): void
    {
        Showcase::factory()->create(['judul' => 'Situs Eskul', 'kategori' => 'Eskul & Organisasi', 'unggulan' => true]);
        Showcase::factory()->create(['judul' => 'Gim Huruf', 'kategori' => 'Game']);

        $res = $this->get(route('showcase.index', ['kategori' => 'Game']))->assertOk();

        $res->assertSee('Gim Huruf')->assertDontSee('Situs Eskul');
        $this->assertStringNotContainsString('data-carousel-slide', $res->getContent());
    }

    public function test_halaman_detail_draft_dan_slug_asing(): void
    {
        Showcase::factory()->create(['judul' => 'Detail Uji', 'slug' => 'detail-uji']);
        Showcase::factory()->create(['slug' => 'draft-uji', 'status' => 'draft']);

        $this->get(route('showcase.show', 'detail-uji'))->assertOk()->assertSee('Detail Uji')->assertSee('https://contoh.sch.id');
        $this->get(route('showcase.show', 'draft-uji'))->assertNotFound();
        $this->get(route('showcase.show', 'tidak-ada'))->assertNotFound();
    }

    public function test_halaman_kosong_tidak_error(): void
    {
        $this->get(route('showcase.index'))->assertOk()->assertSee('Belum ada karya');
    }
}
