<x-public-layout :title="$item->judul" :description="Str::limit($item->deskripsi, 150)">
    <x-section :title="$item->judul" :href="route('showcase.index')" link="← Semua karya" bg="bg-white">
        <div class="grid gap-10 lg:grid-cols-5">
            <x-thumb :src="$item->image_url" :alt="$item->judul" class="nb-card aspect-[16/10] lg:col-span-3" />
            <div class="lg:col-span-2">
                <p class="flex flex-wrap gap-2"><span class="nb-tag bg-sun">{{ $item->kategori }}</span><span class="nb-tag bg-white">{{ $item->tahun }}</span></p>
                @if ($item->pembuat)<p class="mt-4 font-bold">Dibuat oleh: {{ $item->pembuat }}</p>@endif
                @if ($item->deskripsi)<p class="mt-4 whitespace-pre-line text-lg leading-relaxed">{{ $item->deskripsi }}</p>@endif

                @if ($item->teknologi)
                    <h3 class="mt-6 text-xl font-extrabold">Teknologi</h3>
                    <ul class="mt-2 flex flex-wrap gap-2">@foreach ($item->teknologi as $t)<li class="nb-tag bg-leaf">{{ $t }}</li>@endforeach</ul>
                @endif

                @if ($item->url_demo || $item->url_repo)
                    <div class="mt-8 flex flex-wrap gap-4">
                        @if ($item->url_demo)<a href="{{ $item->url_demo }}" target="_blank" rel="noopener noreferrer" class="nb-btn">Kunjungi Website ↗</a>@endif
                        @if ($item->url_repo)<a href="{{ $item->url_repo }}" target="_blank" rel="noopener noreferrer" class="nb-btn nb-btn-light">Source Code ↗</a>@endif
                    </div>
                @endif
            </div>
        </div>
    </x-section>

    @if ($related->isNotEmpty())
        <x-section title="Karya Lainnya">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $r)@include('site.partials.showcase-card', ['item' => $r])@endforeach
            </div>
        </x-section>
    @endif
</x-public-layout>
