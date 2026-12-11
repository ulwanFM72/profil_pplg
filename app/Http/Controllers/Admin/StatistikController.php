<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StatistikRequest;
use App\Models\Statistik;
use Illuminate\Database\Eloquent\Model;

class StatistikController extends ResourceController
{
    protected function model(): string { return Statistik::class; }
    protected function request(): string { return StatistikRequest::class; }
    protected function view(): string { return 'admin.statistik'; }
    protected function routeName(): string { return 'admin.statistik'; }

    protected array $searchable = ['label'];
    protected string $orderBy = 'urutan';
    protected string $direction = 'asc';

    protected function formData(): array
    {
        return ['sumberList' => Statistik::SUMBER];
    }

    protected function payload(array $data, ?Model $item): array
    {
        $data['urutan'] = $data['urutan'] ?? 0;
        // Sumber otomatis: simpan juga nilai terakhir sebagai cadangan; tampilan publik tetap memakai angka live.
        $data['nilai'] = $data['sumber'] === 'manual'
            ? (int) ($data['nilai'] ?? 0)
            : (Statistik::hitung($data['sumber']) ?? 0);

        return $data;
    }
}
