<x-admin-layout title="Showcase">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="mb-0 text-muted small">Karya siswa PPLG yang ditampilkan di halaman publik <a href="{{ route('showcase.index') }}" target="_blank" rel="noopener">/showcase</a>.</p>
        <a href="{{ route('admin.showcase.create') }}" class="btn btn-danger">+ Tambah Data</a>
    </div>

    <x-admin.toolbar placeholder="Cari judul / pembuat…">
        <div class="col-sm-3">
            <label class="form-label small fw-bold">Kategori</label>
            <select name="kategori" class="form-select" onchange="this.form.submit()">
                <option value="">Semua</option>
                @foreach ($kategoriList as $k)
                    <option value="{{ $k }}" @selected(request('kategori') === $k)>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-2">
            <label class="form-label small fw-bold">Status</label>
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua</option>
                <option value="tampil" @selected(request('status') === 'tampil')>Tampil</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
        </div>
    </x-admin.toolbar>

    <div class="card admin-shadow bg-white">
        <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead><tr><th>Thumbnail</th><th>Judul</th><th>Kategori</th><th>Tahun</th><th>Carousel</th><th>Urutan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>@if ($row->image_url)<img src="{{ $row->image_url }}" class="border border-2 border-dark" style="width:72px;height:48px;object-fit:cover" alt="">@endif</td>
                        <td>
                            <span class="fw-bold">{{ $row->judul }}</span>
                            @if ($row->pembuat)<br><small class="text-muted">{{ $row->pembuat }}</small>@endif
                        </td>
                        <td>{{ $row->kategori }}</td>
                        <td>{{ $row->tahun }}</td>
                        <td>@if ($row->unggulan)<span class="badge text-bg-warning">★ Unggulan</span>@else<span class="text-muted">—</span>@endif</td>
                        <td>{{ $row->urutan }}</td>
                        <td><span class="badge text-bg-{{ $row->status === 'tampil' ? 'success' : 'secondary' }}">{{ ucfirst($row->status) }}</span></td>
                        <td class="text-end text-nowrap">
                            @if ($row->status === 'tampil')
                                <a href="{{ route('showcase.show', $row->slug) }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">Lihat</a>
                            @endif
                            <a href="{{ route('admin.showcase.edit', $row->id) }}" class="btn btn-outline-dark btn-sm">Ubah</a>
                            <x-admin.delete-form :action="route('admin.showcase.destroy', $row->id)" />
                        </td>
                    </tr>
                @empty
                    <x-admin.empty-state :colspan="8" />
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
    <div class="mt-3">{{ $rows->links('pagination::bootstrap-5') }}</div>
</x-admin-layout>
