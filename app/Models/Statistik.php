<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Statistik extends Model
{
    use HasImageUrl;

    protected $table = 'statistik';
    protected $guarded = [];
    protected string $imageColumn = 'ikon';
    protected $casts = ['tampil' => 'boolean'];

    /** Pilihan sumber nilai. 'manual' memakai kolom nilai; lainnya dihitung langsung dari data aplikasi. */
    public const SUMBER = [
        'manual' => 'Isi manual',
        'siswa' => 'Jumlah Siswa (dari menu Profil)',
        'guru' => 'Jumlah Guru (dari menu Profil)',
        'laboratorium' => 'Jumlah Laboratorium',
        'angkatan' => 'Jumlah Angkatan',
        'asset' => 'Total Asset (unit)',
        'galeri' => 'Jumlah Foto Galeri',
    ];

    public function scopeTampil($q) { return $q->where('tampil', true)->orderBy('urutan'); }

    /** Angka live dari data aplikasi; sama persis dengan yang dipakai Profil dan Dashboard. null = manual/tak dikenal. */
    public static function hitung(string $sumber): ?int
    {
        return match ($sumber) {
            'siswa' => (int) ProgramKeahlian::value('jumlah_siswa'),
            'guru' => (int) ProgramKeahlian::value('jumlah_guru'),
            'laboratorium' => Laboratorium::count(),
            'angkatan' => Angkatan::count(),
            'asset' => (int) Asset::sum('jumlah'),
            'galeri' => Galeri::count(),
            default => null,
        };
    }

    /** Nilai yang benar-benar ditampilkan (live bila sumber bukan manual). */
    public function nilaiAktual(): int
    {
        return static::hitung($this->sumber) ?? (int) $this->nilai;
    }
}
