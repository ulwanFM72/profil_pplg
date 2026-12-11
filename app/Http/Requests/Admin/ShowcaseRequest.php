<?php

namespace App\Http\Requests\Admin;

use App\Models\Showcase;
use Illuminate\Validation\Rule;

class ShowcaseRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(Showcase::KATEGORI)],
            'deskripsi' => ['nullable', 'string', 'max:3000'],
            // Hanya http/https agar tidak bisa disisipi javascript:/data: URL.
            'url_demo' => ['nullable', 'url:http,https', 'max:255'],
            'url_repo' => ['nullable', 'url:http,https', 'max:255'],
            'teknologi' => ['nullable', 'string', 'max:500'],
            'pembuat' => ['nullable', 'string', 'max:150'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:'.(now()->year + 1)],
            'unggulan' => ['required', 'in:1,0'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'status' => ['required', 'in:tampil,draft'],
            'foto' => $this->imageRule(),
        ];
    }
}
