<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Showcase;
use Illuminate\Http\Request;

class ShowcaseController extends Controller
{
    public function index(Request $request)
    {
        $kategori = in_array($request->kategori, Showcase::KATEGORI, true) ? $request->kategori : null;

        $tersedia = Showcase::tampil()->distinct()->pluck('kategori');

        return view('site.showcase.index', [
            // Carousel hanya untuk tampilan awal (tanpa filter) agar tidak redundan dengan grid.
            'featured' => $kategori ? collect() : Showcase::tampil()->unggulan()->urut()->take(8)->get(),
            'items' => Showcase::tampil()->when($kategori, fn ($q) => $q->where('kategori', $kategori))
                ->urut()->paginate(9)->withQueryString(),
            'kategoriList' => array_values(array_filter(Showcase::KATEGORI, fn ($k) => $tersedia->contains($k))),
            'kategori' => $kategori,
        ]);
    }

    public function show(string $slug)
    {
        $item = Showcase::tampil()->where('slug', $slug)->firstOrFail();

        return view('site.showcase.show', [
            'item' => $item,
            'related' => Showcase::tampil()->where('kategori', $item->kategori)->whereKeyNot($item->id)->urut()->take(3)->get(),
        ]);
    }
}
