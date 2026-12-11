{{-- Carousel karya unggulan: scroll-snap + tombol, titik, swipe, dan panah keyboard (lihat public.js). --}}
@php $total = $featured->count(); @endphp
<div data-carousel role="region" aria-roledescription="carousel" aria-label="Karya unggulan siswa PPLG" tabindex="0" class="focus:outline-none focus-visible:ring-4 focus-visible:ring-sun">
    <div data-carousel-track class="nb-carousel-track relative flex snap-x snap-mandatory gap-6 overflow-x-auto px-1 pb-4 pr-2 pt-1">
        @foreach ($featured as $i => $s)
            @php $bg = ['bg-sun', 'bg-sky', 'bg-leaf', 'bg-white'][$i % 4]; @endphp
            <article data-carousel-slide role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} dari {{ $total }}"
                     class="grid w-full flex-none snap-start border-[3px] border-ink bg-white shadow-nb md:grid-cols-5">
                <a href="{{ route('showcase.show', $s->slug) }}" class="block border-b-[3px] border-ink md:col-span-3 md:border-b-0 md:border-r-[3px]" tabindex="-1" aria-hidden="true">
                    <x-thumb :src="$s->image_url" :alt="$s->judul" class="aspect-[16/10] h-full md:aspect-auto md:min-h-80" />
                </a>
                <div class="flex flex-col justify-between gap-4 p-5 md:col-span-2 md:p-6 {{ $bg }}">
                    <div>
                        <p class="flex items-center justify-between gap-2">
                            <span class="nb-tag bg-white">{{ $s->kategori }}</span>
                            <span class="font-extrabold tabular-nums">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}/{{ str_pad($total, 2, '0', STR_PAD_LEFT) }}</span>
                        </p>
                        <h3 class="mt-4 text-2xl font-extrabold leading-tight sm:text-3xl">{{ $s->judul }}</h3>
                        <p class="mt-1 text-sm font-bold">@if ($s->pembuat){{ $s->pembuat }} · @endif{{ $s->tahun }}</p>
                        @if ($s->deskripsi)<p class="mt-3">{{ Str::limit($s->deskripsi, 150) }}</p>@endif
                        @if ($s->teknologi)
                            <ul class="mt-3 flex flex-wrap gap-2">@foreach (array_slice($s->teknologi, 0, 4) as $t)<li class="nb-tag bg-white py-0 text-xs">{{ $t }}</li>@endforeach</ul>
                        @endif
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('showcase.show', $s->slug) }}" class="nb-btn">Lihat Detail</a>
                        @if ($s->url_demo)<a href="{{ $s->url_demo }}" target="_blank" rel="noopener noreferrer" class="nb-btn nb-btn-light">Kunjungi ↗</a>@endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    @if ($total > 1)
        <div class="mt-5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2" role="group" aria-label="Pilih karya">
                @foreach ($featured as $i => $s)
                    <button type="button" data-carousel-dot class="nb-dot" aria-label="Ke karya {{ $i + 1 }}: {{ $s->judul }}" @if ($i === 0) aria-current="true" @endif></button>
                @endforeach
            </div>
            <p class="sr-only" aria-live="polite" data-carousel-status></p>
            <div class="flex gap-3">
                <button type="button" data-carousel-prev class="nb-btn nb-btn-light disabled:pointer-events-none disabled:opacity-40" aria-label="Karya sebelumnya">←</button>
                <button type="button" data-carousel-next class="nb-btn nb-btn-light disabled:pointer-events-none disabled:opacity-40" aria-label="Karya berikutnya">→</button>
            </div>
        </div>
    @endif
</div>
