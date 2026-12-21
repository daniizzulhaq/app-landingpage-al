<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ActivityReport;
use App\Models\Album;
use App\Models\Document;
use App\Models\Video;

class GalleryController extends Controller
{
    public function collection(string $jenis)
    {
        abort_unless(in_array($jenis, ['penpas', 'ucapan'], true), 404);

        return view('site.gallery.collection', [
            'label' => Album::TYPES[$jenis],
            'albums' => Album::published()->where('jenis', $jenis)->with('cover')->withCount('photos')->has('photos')
                ->orderByDesc('tanggal')->orderByDesc('id')->paginate(12),
        ]);
    }

    public function magazines()
    {
        return view('site.gallery.magazines', ['documents' => Document::where('kategori', 'majalah')->orderByDesc('tahun')->orderByDesc('id')->paginate(12)]);
    }

    public function photos()
    {
        return view('site.gallery.photos', [
            'reports' => ActivityReport::published()->withPhotos()->with('unit')->orderByDesc('tanggal')->orderByDesc('id')->paginate(12, ['*'], 'reports_page'),
            'albums' => Album::published()->with('cover')->withCount('photos')->has('photos')
                ->orderByDesc('tanggal')->orderByDesc('id')->paginate(12),
        ]);
    }

    public function album(string $slug)
    {
        $album = Album::published()->where('slug', $slug)->with(['photos', 'unit'])->firstOrFail();

        return view('site.gallery.album', compact('album'));
    }

    public function videos()
    {
        return view('site.gallery.videos', [
            'reports' => ActivityReport::published()->withVideo()->with('unit')->orderByDesc('tanggal')->orderByDesc('id')->paginate(12, ['*'], 'reports_page'),
            'videos' => Video::orderByDesc('tanggal')->orderByDesc('id')->paginate(12),
        ]);
    }
}
