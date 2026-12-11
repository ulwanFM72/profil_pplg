<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Karya hasil siswa PPLG (website sekolah, pendaftaran, eskul, aplikasi, dll). */
class Showcase extends Model
{
    use HasFactory, HasImageUrl, SoftDeletes;

    protected $table = 'showcase';
    protected $guarded = [];
    protected string $imageColumn = 'foto';
    protected $casts = ['teknologi' => 'array', 'unggulan' => 'boolean'];

    public const KATEGORI = [
        'Website Sekolah',
        'Pendaftaran Online',
        'Eskul & Organisasi',
        'Aplikasi Web',
        'Aplikasi Mobile',
        'Game',
        'Desain UI/UX',
        'Lainnya',
    ];

    /** Hanya karya yang berstatus "tampil" yang boleh terlihat publik. */
    public function scopeTampil(Builder $q): Builder
    {
        return $q->where('status', 'tampil');
    }

    public function scopeUnggulan(Builder $q): Builder
    {
        return $q->where('unggulan', true);
    }

    public function scopeUrut(Builder $q): Builder
    {
        return $q->orderBy('urutan')->orderByDesc('tahun')->orderBy('judul');
    }
}
