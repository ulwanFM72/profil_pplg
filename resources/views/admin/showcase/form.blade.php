<x-admin-layout :title="$item->exists ? 'Ubah Showcase' : 'Tambah Showcase'">
    <form method="POST" action="{{ $item->exists ? route('admin.showcase.update', $item->id) : route('admin.showcase.store') }}" enctype="multipart/form-data" class="card admin-shadow p-4 bg-white" style="max-width:720px" novalidate>
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="mb-3">
            <label for="judul" class="form-label fw-bold">Judul Karya</label>
            <input id="judul" name="judul" value="{{ old('judul', $item->judul) }}" class="form-control @error('judul') is-invalid @enderror">
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label for="kategori" class="form-label fw-bold">Kategori</label>
                <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                    @foreach ($kategoriList as $k)
                        <option value="{{ $k }}" @selected(old('kategori', $item->kategori) === $k)>{{ $k }}</option>
                    @endforeach
                </select>
                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-3">
                <label for="tahun" class="form-label fw-bold">Tahun</label>
                <input type="number" id="tahun" name="tahun" value="{{ old('tahun', $item->tahun ?? now()->year) }}" class="form-control @error('tahun') is-invalid @enderror">
                @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-3">
                <label for="status" class="form-label fw-bold">Status</label>
                <select id="status" name="status" class="form-select">
                    @foreach (['tampil' => 'Tampil', 'draft' => 'Draft'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('status', $item->status ?? 'tampil') === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="pembuat" class="form-label fw-bold">Pembuat <span class="fw-normal text-muted">(nama siswa / tim, opsional)</span></label>
            <input id="pembuat" name="pembuat" value="{{ old('pembuat', $item->pembuat) }}" class="form-control @error('pembuat') is-invalid @enderror">
            @error('pembuat')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $item->deskripsi) }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label for="url_demo" class="form-label fw-bold">Link Website / Demo</label>
                <input type="url" id="url_demo" name="url_demo" placeholder="https://…" value="{{ old('url_demo', $item->url_demo) }}" class="form-control @error('url_demo') is-invalid @enderror">
                @error('url_demo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-6">
                <label for="url_repo" class="form-label fw-bold">Link Repository <span class="fw-normal text-muted">(opsional)</span></label>
                <input type="url" id="url_repo" name="url_repo" placeholder="https://github.com/…" value="{{ old('url_repo', $item->url_repo) }}" class="form-control @error('url_repo') is-invalid @enderror">
                @error('url_repo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="teknologi" class="form-label fw-bold">Teknologi <span class="fw-normal text-muted">(pisahkan dengan koma, maks. 10)</span></label>
            <input id="teknologi" name="teknologi" placeholder="Laravel, Vue.js, MySQL" value="{{ old('teknologi', is_array($item->teknologi) ? implode(', ', $item->teknologi) : '') }}" class="form-control @error('teknologi') is-invalid @enderror">
            @error('teknologi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label for="unggulan" class="form-label fw-bold">Tampil di Carousel</label>
                <select id="unggulan" name="unggulan" class="form-select">
                    <option value="0" @selected((string) (int) old('unggulan', $item->unggulan ?? false) === '0')>Tidak</option>
                    <option value="1" @selected((string) (int) old('unggulan', $item->unggulan ?? false) === '1')>Ya (karya unggulan)</option>
                </select>
                <div class="form-text">Karya unggulan tampil di carousel atas halaman Showcase (maks. 8).</div>
            </div>
            <div class="col-sm-6">
                <label for="urutan" class="form-label fw-bold">Urutan</label>
                <input type="number" id="urutan" name="urutan" min="0" value="{{ old('urutan', $item->urutan ?? 0) }}" class="form-control @error('urutan') is-invalid @enderror">
                <div class="form-text">Angka kecil tampil lebih dulu.</div>
                @error('urutan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <x-admin.image-field name="foto" label="Thumbnail / Screenshot" :current="$item->image_url" />

        <div class="d-flex gap-2">
            <button class="btn btn-dark">Simpan</button>
            <a href="{{ route('admin.showcase.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</x-admin-layout>
