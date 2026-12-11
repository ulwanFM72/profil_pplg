<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ShowcaseRequest;
use App\Models\Showcase;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ShowcaseController extends ResourceController
{
    protected function model(): string { return Showcase::class; }
    protected function request(): string { return ShowcaseRequest::class; }
    protected function view(): string { return 'admin.showcase'; }
    protected function routeName(): string { return 'admin.showcase'; }

    protected array $images = ['foto' => 'showcase'];
    protected array $searchable = ['judul', 'pembuat', 'deskripsi'];
    protected array $filterable = ['kategori', 'status'];
    protected string $orderBy = 'urutan';
    protected string $direction = 'asc';

    protected function formData(): array
    {
        return ['kategoriList' => Showcase::KATEGORI];
    }

    protected function payload(array $data, ?Model $item): array
    {
        $data['slug'] = $this->uniqueSlug($data['judul'], $item);
        $data['urutan'] = (int) ($data['urutan'] ?? 0);
        $data['unggulan'] = (bool) $data['unggulan'];

        // Input teknologi: dipisah koma atau baris baru → array tag (maks. 10).
        $data['teknologi'] = collect(preg_split('/[\r\n,]+/', (string) ($data['teknologi'] ?? '')))
            ->map(fn ($t) => Str::limit(trim($t), 30, ''))->filter()->unique()->take(10)->values()->all();

        return $data;
    }

    private function uniqueSlug(string $judul, ?Model $item): string
    {
        $base = $slug = Str::slug($judul) ?: 'karya';
        $i = 2;
        while (Showcase::withTrashed()->where('slug', $slug)->when($item, fn ($q) => $q->whereKeyNot($item->id))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
