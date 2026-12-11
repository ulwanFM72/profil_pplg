{{-- Kartu karya di grid. Seluruh kartu = satu tautan ke halaman detail. --}}
<a href="{{ route('showcase.show', $item->slug) }}" class="nb-card block h-full">
    <div class="relative">
        <x-thumb :src="$item->image_url" :alt="$item->judul" class="aspect-[16/10] border-b-[3px] border-ink" />
        <span class="nb-tag absolute left-3 top-3 bg-sun shadow-nb-sm">{{ $item->kategori }}</span>
    </div>
    <div class="p-4">
        <h3 class="text-xl font-extrabold leading-snug">{{ $item->judul }}</h3>
        <p class="mt-1 text-sm font-bold text-ink/70">@if ($item->pembuat){{ $item->pembuat }} · @endif{{ $item->tahun }}</p>
        @if ($item->deskripsi)<p class="mt-2 text-sm">{{ Str::limit($item->deskripsi, 100) }}</p>@endif
        @if ($item->teknologi)
            <ul class="mt-3 flex flex-wrap gap-2">
                @foreach (array_slice($item->teknologi, 0, 4) as $t)<li class="nb-tag bg-white py-0 text-xs">{{ $t }}</li>@endforeach
            </ul>
        @endif
    </div>
</a>
