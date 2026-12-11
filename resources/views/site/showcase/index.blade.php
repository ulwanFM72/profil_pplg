<x-public-layout title="Showcase" description="Karya hasil siswa PPLG: website sekolah, pendaftaran online, eskul, aplikasi, dan lainnya.">
    @if ($featured->isNotEmpty())
        <x-section title="Showcase" bg="bg-white">
            <p class="-mt-2 mb-8 max-w-3xl text-lg">Karya nyata yang dibuat siswa PPLG — dari website sekolah, sistem pendaftaran, sampai aplikasi untuk eskul.</p>
            @include('site.partials.showcase-carousel', ['featured' => $featured])
        </x-section>
    @endif

    <x-section :title="$featured->isNotEmpty() ? 'Semua Karya' : 'Showcase'">
        @if (count($kategoriList) > 0)
            <nav aria-label="Filter kategori" class="mb-8 flex flex-wrap gap-3">
                <a href="{{ route('showcase.index') }}" @if (! $kategori) aria-current="page" @endif
                   class="nb-tag {{ ! $kategori ? 'bg-ink text-white' : 'bg-white hover:bg-sun' }}">Semua</a>
                @foreach ($kategoriList as $k)
                    <a href="{{ route('showcase.index', ['kategori' => $k]) }}" @if ($kategori === $k) aria-current="page" @endif
                       class="nb-tag {{ $kategori === $k ? 'bg-ink text-white' : 'bg-white hover:bg-sun' }}">{{ $k }}</a>
                @endforeach
            </nav>
        @endif

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($items as $item)
                @include('site.partials.showcase-card', ['item' => $item])
            @empty
                <p class="nb-card col-span-full p-8 text-center font-bold">Belum ada karya{{ $kategori ? ' pada kategori ini' : '' }}.</p>
            @endforelse
        </div>
        <div class="mt-8">{{ $items->links() }}</div>
    </x-section>
</x-public-layout>
