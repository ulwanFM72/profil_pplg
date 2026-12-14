<?php

namespace Database\Factories;

use App\Models\Showcase;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ShowcaseFactory extends Factory
{
    public function definition(): array
    {
        $judul = 'Karya '.fake()->unique()->words(2, true);

        return [
            'judul' => $judul,
            'slug' => Str::slug($judul).'-'.fake()->unique()->numberBetween(1, 99999),
            'kategori' => fake()->randomElement(Showcase::KATEGORI),
            'deskripsi' => fake()->paragraph(),
            'url_demo' => 'https://contoh.sch.id',
            'url_repo' => null,
            'teknologi' => ['Laravel', 'MySQL'],
            'pembuat' => 'Tim PPLG',
            'tahun' => 2026,
            'unggulan' => false,
            'urutan' => 0,
            'status' => 'tampil',
        ];
    }
}
