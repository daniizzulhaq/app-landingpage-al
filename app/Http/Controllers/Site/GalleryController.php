<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\ActivityReport;
use App\Models\Video;

class GalleryController extends Controller
{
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
