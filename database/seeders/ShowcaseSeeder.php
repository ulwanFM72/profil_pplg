<?php

namespace Database\Seeders;

use App\Models\Showcase;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Contoh data Showcase (tanpa gambar; halaman publik menampilkan placeholder huruf).
 * Jalankan:  php artisan db:seed --class=ShowcaseSeeder
 * Aman dijalankan berulang (updateOrCreate berdasarkan slug). Ganti dengan karya asli lewat /admin/showcase.
 */
class ShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Website Resmi Sekolah', 'Website Sekolah', 'Portal informasi sekolah: berita, profil, jurusan, dan galeri kegiatan.', ['Laravel', 'Tailwind', 'MySQL'], 'Tim Web Sekolah', 2026, true],
            ['Sistem Pendaftaran Peserta Didik Baru', 'Pendaftaran Online', 'Pendaftaran online calon siswa lengkap dengan unggah berkas dan pengumuman seleksi.', ['Laravel', 'Vue.js', 'MySQL'], 'Tim PPDB', 2026, true],
            ['Website Ekstrakurikuler', 'Eskul & Organisasi', 'Katalog eskul, jadwal latihan, dan pendaftaran anggota baru.', ['Laravel', 'Bootstrap'], 'Siswa XI PPLG', 2025, true],
            ['E-Voting OSIS', 'Aplikasi Web', 'Pemilihan ketua dan wakil ketua OSIS secara digital dengan hasil real-time.', ['Vue 3', 'Laravel API', 'MySQL'], 'Tim OSKAZIE', 2026, true],
            ['Bank Sampah Digital', 'Aplikasi Web', 'Pencatatan setoran sampah, poin siswa, dan penukaran hadiah.', ['Vue.js', 'Laravel', 'MySQL'], 'Tim Eco-Bank', 2026, false],
            ['Game Edukasi Pengenalan Huruf', 'Game', 'Gim sederhana untuk belajar mengenal huruf dan kata bagi anak usia dini.', ['Unity', 'C#'], 'Siswa X PPLG', 2025, false],
        ];

        foreach ($data as $i => [$judul, $kategori, $deskripsi, $tek, $pembuat, $tahun, $unggulan]) {
            Showcase::updateOrCreate(['slug' => Str::slug($judul)], [
                'judul' => $judul, 'kategori' => $kategori, 'deskripsi' => $deskripsi,
                'teknologi' => $tek, 'pembuat' => $pembuat, 'tahun' => $tahun,
                'unggulan' => $unggulan, 'urutan' => $i, 'status' => 'tampil',
            ]);
        }
    }
}
